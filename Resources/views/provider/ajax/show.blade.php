<div class="modal-header">
    <h5 class="modal-title">@lang('servermanager::app.provider.viewProvider')</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body">
    <div class="row border-grey border-radius-10 p-20">
        <div class="col-lg-6">
            <div class="form-group my-3">
                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('servermanager::app.provider.name')</label>
                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">{{ $provider->name }}</p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-group my-3">
                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('servermanager::app.provider.url')</label>
                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">
                    <a href="{{ $provider->url }}" target="_blank" class="text-primary">{{ $provider->url }}</a>
                </p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-group my-3">
                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('servermanager::app.provider.type')</label>
                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">
                    <span class="badge {{ $provider->getTypeBadgeClass() }}">{{ ucfirst($provider->type) }}</span>
                </p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-group my-3">
                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('app.status')</label>
                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">
                    <span class="badge {{ $provider->getStatusBadgeClass() }}">{{ ucfirst($provider->status) }}</span>
                </p>
            </div>
        </div>

        @if($provider->description)
        <div class="col-lg-12">
            <div class="form-group my-3">
                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('app.description')</label>
                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">{{ $provider->description }}</p>
            </div>
        </div>
        @endif

        <div class="col-lg-6">
            <div class="form-group my-3">
                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('app.createdBy')</label>
                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">
                    {{ $provider->createdBy ? $provider->createdBy->name : __('app.na') }}
                </p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-group my-3">
                <label class="f-14 text-dark-grey mb-12 text-capitalize">@lang('app.createdOn')</label>
                <p class="mb-0 f-21 text-capitalize font-weight-bold text-dark-grey">
                    {{ $provider->created_at ? $provider->created_at->format($global->date_format) : __('app.na') }}
                </p>
            </div>
        </div>

        @if($provider->updatedBy)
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
        @endif
    </div>
</div>

<div class="modal-footer">
    @if($editPermission == 'all' || $editPermission == 'added' || $editPermission == 'owned' || $editPermission == 'both')
        <x-forms.button-primary class="mr-3 edit-table-row" data-provider-id="{{ $provider->id }}" icon="edit">
            @lang('app.edit')
        </x-forms.button-primary>
    @endif

    @if($deletePermission == 'all' || $deletePermission == 'added' || $deletePermission == 'owned' || $deletePermission == 'both')
        <x-forms.button-danger class="delete-table-row" data-provider-id="{{ $provider->id }}" icon="trash">
            @lang('app.delete')
        </x-forms.button-danger>
    @endif

    <x-forms.button-cancel data-dismiss="modal" class="border-0 ml-3">@lang('app.close')</x-forms.button-cancel>
</div>

<script>
    $('.edit-table-row').click(function() {
        var id = $(this).data('provider-id');
        var url = "{{ route('server-manager.provider.edit', ':id') }}";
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
                var url = "{{ route('server-manager.provider.destroy', ':id') }}";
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
