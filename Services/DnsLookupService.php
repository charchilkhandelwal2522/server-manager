<?php

namespace Modules\ServerManager\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class DnsLookupService
{
    /**
     * Get DNS records for a domain using multiple APIs
     */
    public function getDnsRecords(string $domain): array
    {
        // Remove protocol if present
        $domain = $this->cleanDomain($domain);

        // Try to get from cache first
        $cacheKey = "dns_records_{$domain}";
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $dnsData = [
            'domain' => $domain,
            'timestamp' => now(),
            'records' => [],
            'error' => null
        ];

        try {
            // Try local DNS functions first (most reliable)
            $dnsData['records'] = $this->getFromLocalDns($domain);

            // If no records found, try Google DNS API
            if (empty($dnsData['records'])) {
                $dnsData['records'] = $this->getFromGoogleDnsApi($domain);
            }

            // If still no records, try Cloudflare API
            if (empty($dnsData['records'])) {
                $dnsData['records'] = $this->getFromCloudflareApi($domain);
            }

            // Cache the results for 1 hour
            Cache::put($cacheKey, $dnsData, now()->addHour());

        } catch (\Exception $e) {
            Log::error('DNS lookup failed for domain: ' . $domain, ['error' => $e->getMessage()]);
            $dnsData['error'] = 'Failed to fetch DNS records: ' . $e->getMessage();
        }

        return $dnsData;
    }

    /**
     * Get DNS records from Cloudflare API
     */
    private function getFromCloudflareApi(string $domain): array
    {
        try {
            $response = Http::timeout(10)->get("https://dns.google/resolve", [
                'name' => $domain,
                'type' => 'ANY'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $this->parseGoogleDnsResponse($data);
            }
        } catch (\Exception $e) {
            Log::warning('Cloudflare DNS API failed: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Get DNS records from Google DNS API
     */
    private function getFromGoogleDnsApi(string $domain): array
    {
        try {
            $response = Http::timeout(10)->get("https://dns.google/resolve", [
                'name' => $domain,
                'type' => 'ANY'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $this->parseGoogleDnsResponse($data);
            }
        } catch (\Exception $e) {
            Log::warning('Google DNS API failed: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Get DNS records using local DNS functions
     */
    private function getFromLocalDns(string $domain): array
    {
        $records = [];

        // Get A records
        $aRecords = dns_get_record($domain, DNS_A);
        if ($aRecords) {
            $records['A'] = $aRecords;
        }

        // Get AAAA records (IPv6)
        $aaaaRecords = dns_get_record($domain, DNS_AAAA);
        if ($aaaaRecords) {
            $records['AAAA'] = $aaaaRecords;
        }

        // Get MX records
        $mxRecords = dns_get_record($domain, DNS_MX);
        if ($mxRecords) {
            $records['MX'] = $mxRecords;
        }

        // Get CNAME records
        $cnameRecords = dns_get_record($domain, DNS_CNAME);
        if ($cnameRecords) {
            $records['CNAME'] = $cnameRecords;
        }

        // Get TXT records
        $txtRecords = dns_get_record($domain, DNS_TXT);
        if ($txtRecords) {
            $records['TXT'] = $txtRecords;
        }

        // Get NS records
        $nsRecords = dns_get_record($domain, DNS_NS);
        if ($nsRecords) {
            $records['NS'] = $nsRecords;
        }

        // Get SOA record
        $soaRecords = dns_get_record($domain, DNS_SOA);
        if ($soaRecords) {
            $records['SOA'] = $soaRecords;
        }

        return $records;
    }

    /**
     * Parse Google DNS API response
     */
    private function parseGoogleDnsResponse(array $data): array
    {
        $records = [];

        // DNS record type mapping
        $dnsTypes = [
            1 => 'A',      // IPv4 address
            2 => 'NS',     // Nameserver
            5 => 'CNAME',  // Canonical name
            6 => 'SOA',    // Start of authority
            15 => 'MX',    // Mail exchange
            16 => 'TXT',   // Text record
            28 => 'AAAA',  // IPv6 address
            65 => 'HTTPS', // HTTPS record
            257 => 'CAA',  // Certification Authority Authorization
        ];

        if (isset($data['Answer'])) {
            foreach ($data['Answer'] as $answer) {
                $type = $answer['type'] ?? null;
                $data = $answer['data'] ?? '';

                if ($type) {
                    // Convert numeric type to string
                    $typeString = $dnsTypes[$type] ?? "TYPE{$type}";

                    if (!isset($records[$typeString])) {
                        $records[$typeString] = [];
                    }
                    $records[$typeString][] = [
                        'data' => $data,
                        'ttl' => $answer['TTL'] ?? null,
                        'class' => $answer['class'] ?? 'IN'
                    ];
                }
            }
        }

        return $records;
    }

    /**
     * Get formatted DNS records for display
     */
    public function getFormattedDnsRecords(string $domain): array
    {
        $dnsData = $this->getDnsRecords($domain);

        if (isset($dnsData['error'])) {
            return [
                'error' => $dnsData['error'],
                'records' => []
            ];
        }

        $formatted = [];
        $records = $dnsData['records'] ?? [];

        // Format A records
        if (isset($records['A'])) {
            $formatted['A'] = array_map(function($record) {
                return [
                    'type' => 'A',
                    'name' => $record['host'] ?? $record['data'] ?? '',
                    'value' => $record['ip'] ?? $record['data'] ?? '',
                    'ttl' => $record['ttl'] ?? $record['class'] ?? 'N/A'
                ];
            }, $records['A']);
        }

        // Format AAAA records
        if (isset($records['AAAA'])) {
            $formatted['AAAA'] = array_map(function($record) {
                return [
                    'type' => 'AAAA',
                    'name' => $record['host'] ?? $record['data'] ?? '',
                    'value' => $record['ipv6'] ?? $record['data'] ?? '',
                    'ttl' => $record['ttl'] ?? $record['class'] ?? 'N/A'
                ];
            }, $records['AAAA']);
        }

        // Format MX records
        if (isset($records['MX'])) {
            $formatted['MX'] = array_map(function($record) {
                return [
                    'type' => 'MX',
                    'name' => $record['host'] ?? '',
                    'value' => $record['target'] ?? $record['data'] ?? '',
                    'priority' => $record['pri'] ?? 'N/A',
                    'ttl' => $record['ttl'] ?? $record['class'] ?? 'N/A'
                ];
            }, $records['MX']);
        }

        // Format CNAME records
        if (isset($records['CNAME'])) {
            $formatted['CNAME'] = array_map(function($record) {
                return [
                    'type' => 'CNAME',
                    'name' => $record['host'] ?? '',
                    'value' => $record['target'] ?? $record['data'] ?? '',
                    'ttl' => $record['ttl'] ?? $record['class'] ?? 'N/A'
                ];
            }, $records['CNAME']);
        }

        // Format TXT records
        if (isset($records['TXT'])) {
            $formatted['TXT'] = array_map(function($record) {
                return [
                    'type' => 'TXT',
                    'name' => $record['host'] ?? '',
                    'value' => $record['txt'] ?? $record['data'] ?? '',
                    'ttl' => $record['ttl'] ?? $record['class'] ?? 'N/A'
                ];
            }, $records['TXT']);
        }

        // Format NS records
        if (isset($records['NS'])) {
            $formatted['NS'] = array_map(function($record) {
                return [
                    'type' => 'NS',
                    'name' => $record['host'] ?? '',
                    'value' => $record['target'] ?? $record['data'] ?? '',
                    'ttl' => $record['ttl'] ?? $record['class'] ?? 'N/A'
                ];
            }, $records['NS']);
        }

        // Format SOA record
        if (isset($records['SOA'])) {
            $soa = $records['SOA'][0] ?? [];
            $formatted['SOA'] = [
                [
                    'type' => 'SOA',
                    'name' => $soa['host'] ?? '',
                    'value' => $soa['mname'] ?? $soa['data'] ?? '',
                    'admin' => $soa['rname'] ?? '',
                    'serial' => $soa['serial'] ?? '',
                    'refresh' => $soa['refresh'] ?? '',
                    'retry' => $soa['retry'] ?? '',
                    'expire' => $soa['expire'] ?? '',
                    'minimum' => $soa['minimum-ttl'] ?? '',
                    'ttl' => $soa['ttl'] ?? $soa['class'] ?? 'N/A'
                ]
            ];
        }

        return [
            'domain' => $domain,
            'timestamp' => $dnsData['timestamp'] ?? now(),
            'records' => $formatted,
            'summary' => $this->getDnsSummary($formatted)
        ];
    }

    /**
     * Get DNS summary statistics
     */
    private function getDnsSummary(array $records): array
    {
        $summary = [
            'total_records' => 0,
            'record_types' => [],
            'nameservers' => [],
            'mail_servers' => [],
            'ip_addresses' => []
        ];

        foreach ($records as $type => $typeRecords) {
            $summary['total_records'] += count($typeRecords);
            $summary['record_types'][] = $type;

            foreach ($typeRecords as $record) {
                switch ($type) {
                    case 'NS':
                        $summary['nameservers'][] = $record['value'];
                        break;
                    case 'MX':
                        $summary['mail_servers'][] = $record['value'];
                        break;
                    case 'A':
                    case 'AAAA':
                        $summary['ip_addresses'][] = $record['value'];
                        break;
                }
            }
        }

        // Remove duplicates
        $summary['nameservers'] = array_unique($summary['nameservers']);
        $summary['mail_servers'] = array_unique($summary['mail_servers']);
        $summary['ip_addresses'] = array_unique($summary['ip_addresses']);
        $summary['record_types'] = array_unique($summary['record_types']);

        return $summary;
    }

    /**
     * Clean domain name
     */
    private function cleanDomain(string $domain): string
    {
        // Remove protocol
        $domain = preg_replace('/^https?:\/\//', '', $domain);

        // Remove path
        $domain = parse_url($domain, PHP_URL_HOST) ?: $domain;

        // Remove www prefix
        $domain = preg_replace('/^www\./', '', $domain);

        return strtolower(trim($domain));
    }

    /**
     * Check if domain has valid DNS
     */
    public function checkDnsHealth(string $domain): array
    {
        $dnsData = $this->getDnsRecords($domain);

        $health = [
            'domain' => $domain,
            'has_dns' => false,
            'has_a_record' => false,
            'has_mx_record' => false,
            'has_ns_record' => false,
            'nameservers' => [],
            'ip_addresses' => [],
            'mail_servers' => [],
            'issues' => []
        ];

        if (isset($dnsData['error'])) {
            $health['issues'][] = $dnsData['error'];
            return $health;
        }

        $records = $dnsData['records'] ?? [];

        if (!empty($records)) {
            $health['has_dns'] = true;
        }

        // Check A records
        if (isset($records['A']) && !empty($records['A'])) {
            $health['has_a_record'] = true;
            foreach ($records['A'] as $record) {
                $health['ip_addresses'][] = $record['ip'] ?? $record['data'] ?? '';
            }
        } else {
            $health['issues'][] = 'No A records found';
        }

        // Check MX records
        if (isset($records['MX']) && !empty($records['MX'])) {
            $health['has_mx_record'] = true;
            foreach ($records['MX'] as $record) {
                $health['mail_servers'][] = $record['target'] ?? $record['data'] ?? '';
            }
        } else {
            $health['issues'][] = 'No MX records found';
        }

        // Check NS records
        if (isset($records['NS']) && !empty($records['NS'])) {
            $health['has_ns_record'] = true;
            foreach ($records['NS'] as $record) {
                $health['nameservers'][] = $record['target'] ?? $record['data'] ?? '';
            }
        } else {
            $health['issues'][] = 'No NS records found';
        }

        return $health;
    }
}
