{{-- <div class="modal-header">
    <h5 class="modal-title">@lang('servermanager::app.provider.viewProvider')</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div> --}}
<div id="task-detail-section">
    {{-- <h3 class="heading-h1 mb-3">@lang('servermanager::app.provider.viewProvider')</h3> --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="card bg-white border-0 b-shadow-4">
                <div class="card-header bg-white  border-bottom-grey  justify-content-between p-20">
                    <div class="row">
                        <div class="col-lg-8 col-10">
                            @lang('servermanager::app.provider.viewProvider')
                        </div>
                        <div class="col-2 col-lg-4 d-flex justify-content-end text-right">
                            <div class="dropdown">
                                <button
                                    class="btn btn-lg f-14 px-2 py-1 text-dark-grey  rounded  dropdown-toggle"
                                    type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right border-grey rounded b-shadow-4 p-0"
                                    aria-labelledby="dropdownMenuLink" tabindex="0">
                                    <a class="dropdown-item" href="{{ route('provider.edit', $provider->id) }}"
                                        ><i class="mr-2 fa fa-eye"></i>@lang('app.edit')</a>
                                    <a class="dropdown-item delete-provider" href="javascript:;" data-provider-id="{{ $provider->id }}">
                                                <i class="mr-2 fa fa-trash"></i>
                                                @lang('app.delete')
                                            </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="col-12 px-0 pb-3 d-lg-flex d-md-flex d-block">
                        <p class="mb-0 text-lightest f-14 w-30 ">{{ __('servermanager::app.provider.name') }}</p>
                        <p class="mb-0 text-dark-grey f-14 text-wrap text-darkest-grey">
                            {{ $provider->name }}
                        </p>
                    </div>
                    <div class="col-12 px-0 pb-3 d-lg-flex d-md-flex d-block">
                        <p class="mb-0 text-lightest f-14 w-30 ">{{ __('servermanager::app.provider.url') }}</p>
                        <p class="mb-0 text-dark-grey f-14 text-wrap text-darkest-grey">
                            {{ $provider->url }}
                        </p>
                    </div>
                    <div class="col-12 px-0 pb-3 d-lg-flex d-md-flex d-block">
                        <p class="mb-0 text-lightest f-14 w-30 ">{{ __('servermanager::app.provider.type') }}</p>
                        <p class="mb-0 text-dark-grey f-14 text-wrap text-darkest-grey">
                            <span class="badge {{ $provider->getTypeBadgeClass() }}">{{ ucfirst($provider->type) }}</span>
                        </p>
                    </div>
                    <div class="col-12 px-0 pb-3 d-lg-flex d-md-flex d-block">
                        <p class="mb-0 text-lightest f-14 w-30 ">{{ __('app.status') }}</p>
                        <p class="mb-0 text-dark-grey f-14 text-wrap text-darkest-grey">
                            <span class="badge {{ $provider->getStatusBadgeClass() }}">{{ ucfirst($provider->status) }}</span>
                        </p>
                    </div>
                    <div class="col-12 px-0 pb-3 d-lg-flex d-md-flex d-block">
                        <p class="mb-0 text-lightest f-14 w-30 ">{{ __('app.description') }}</p>
                        <p class="mb-0 text-dark-grey f-14 text-wrap text-darkest-grey">
                            {{ $provider->description }}
                        </p>
                    </div>
                    {{-- <div class="col-12 px-0 pb-3 d-lg-flex d-md-flex d-block">
                        <p class="mb-0 text-lightest f-14 w-30 ">{{ __('server-manager.app.createdBy') }}</p>
                        <p class="mb-0 text-dark-grey f-14 text-wrap text-darkest-grey">
                            {{ $provider->createdBy ? $provider->createdBy->name : __('app.na') }}
                        </p>
                    </div>
                    <div class="col-12 px-0 pb-3 d-lg-flex d-md-flex d-block">
                        <p class="mb-0 text-lightest f-14 w-30 ">{{ __('app.createdOn') }}</p>
                        <p class="mb-0 text-dark-grey f-14 text-wrap text-darkest-grey">
                            {{ $provider->created_at ? $provider->created_at->format($global->date_format) : __('app.na') }}
                        </p>
                    </div> --}}

                    {{-- @if($provider->updatedBy)
                        <div class="col-lg-6">
                            <div class="form-group my-3">
                                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('app.updatedBy')</label>
                                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">
                                    {{ $provider->updatedBy->name }}
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group my-3">
                                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('app.updatedOn')</label>
                                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">
                                    {{ $provider->updated_at ? $provider->updated_at->format($global->date_format) : __('app.na') }}
                                </p>
                            </div>
                        </div>
                    @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- <div class="modal-footer">
    @if($editPermission == 'all' || $editPermission == 'added' || $editPermission == 'owned' || $editPermission == 'both')
        <x-forms.button-primary class="mr-3 edit-table-row" data-provider-id="{{ $provider->id }}" icon="edit">
            @lang('app.edit')
        </x-forms.button-primary>
    @endif

    {{-- @if($deletePermission == 'all' || $deletePermission == 'added' || $deletePermission == 'owned' || $deletePermission == 'both')
        <x-forms.button-danger class="delete-table-row" data-provider-id="{{ $provider->id }}" icon="trash">
            @lang('app.delete')
        </x-forms.button-danger>
    @endif --}}

    {{-- <x-forms.button-cancel data-dismiss="modal" class="border-0 ml-3">@lang('app.close')</x-forms.button-cancel>
</div> --}}

<script>
    $('.edit-table-row').click(function() {
        var id = $(this).data('provider-id');
        var url = "{{ route('provider.edit', ':id') }}";
        url = url.replace(':id', id);

        $(MODAL_LG + ' ' + MODAL_HEADING).html('...');
        $.ajaxModal(MODAL_LG, url);
    });

    $('.delete-table-row').click(function() {
        var id = $(this).data('provider-id');
        Swal.fire({
            title: "@lang('messages.sweetAlertTitle')",
            text: "@lang('messages.recoverRecord')",
            icon: 'warning',
            showCancelButton: true,
            focusConfirm: true,
            confirmButtonText: "@lang('messages.confirmDelete')",
            cancelButtonText: "@lang('app.cancel')",
            customClass: {
                confirmButton: 'btn btn-primary mr-3',
                cancelButton: 'btn btn-secondary'
            },
            showClass: {
                popup: 'swal2-noanimation',
                backdrop: 'swal2-noanimation'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                var url = "{{ route('provider.destroy', ':id') }}";
                url = url.replace(':id', id);

                var token = "{{ csrf_token() }}";

                $.easyAjax({
                    type: 'POST',
                    url: url,
                    data: {
                        '_token': token,
                        '_method': 'DELETE'
                    },
                    success: function(response) {
                        if (response.status == "success") {
                            $(MODAL_LG).modal('hide');
                            showTable();
                            Swal.fire({
                                icon: 'success',
                                text: response.message,
                                toast: true,
                                position: 'top-end',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                            });
                        }
                    }
                });
            }
        });
    });

    init(MODAL_LG);
</script>
