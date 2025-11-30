@if (admin_permission_by_name("admin.category.update"))
    <div id="edit-category" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Category") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.category.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                        @include('admin.components.form.hidden-input',[
                            'name'          => 'target',
                            'value'         => old('target'),
                        ])
                        <div class="row mb-10-none">
                            <div class="product-tab">
                                <nav>
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                        @foreach ($languages as $item)
                                            <button class="nav-link @if (get_default_language_code() == $item->code) active @endif" id="{{$item->name}}-tab" data-bs-toggle="tab" data-bs-target="#{{$item->name}}" type="button" role="tab" aria-controls="{{ $item->name }}" aria-selected="true">{{ $item->name }}</button>
                                        @endforeach
                                    </div>
                                </nav>
                                <div class="tab-content" id="nav-tabContent">
                                    @foreach ($languages as $item)
                                        @php
                                            $lang_code = $item->code;
                                        @endphp
                                        <div class="tab-pane @if (get_default_language_code() == $item->code) fade show active @endif" id="{{ $item->name }}" role="tabpanel" aria-labelledby="english-tab">
                                            <div class="col-xl-12 col-lg-12 form-group">
                                                @include('admin.components.form.input',[
                                                    'label'         => __('Name'),
                                                    'label_after'   => '*',
                                                    'name'          => $item->code . "_name_edit",
                                                    'value'         => old($item->code . "_name_edit"),
                                                ])
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-xl-12 col-lg-12 form-group mt-3">
                                <label class="form-label">{{ __('Image') }}</label>
                                <div class="upload-box d-flex align-items-center">
                                    <button type="button" class="btn btn--base me-2" id="edit-image-button" style="display:inline-flex;align-items:center;">
                                        <span class="me-2">📤</span>{{ __('Upload Image') }}
                                    </button>
                                    <span id="edit-image-filename" class="text-muted"></span>
                                </div>
                                <input type="file" name="image" id="edit-image-input" class="d-none" accept="image/*">
                                <div class="mt-3">
                                    <img id="edit-image-preview" src="" alt="" style="max-width:150px;max-height:150px;display:none;border-radius:6px;object-fit:cover;" />
                                </div>
                            </div>

                        <div class="col-xl-12 col-lg-12 form-group mt-3">
                            @include('admin.components.form.input',[
                                'label' => __('Price'),
                                'label_after' => '*',
                                'name' => 'price_edit',
                                'value' => old('price_edit','0.00'),
                                'attributes' => ['type' => 'number', 'step' => '0.01', 'min' => '0']
                            ])
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-between mt-4">
                            <button type="button" class="btn btn--danger modal-close">{{ __('Cancel') }}</button>
                            <button type="submit" class="btn btn--base">{{ __('Update') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            var languages = "{{ $__languages }}";
            languages = JSON.parse(languages.replace(/&quot;/g,'"'));
            var appLocal = "{{ $app_local }}";

            $(document).ready(function(){
                openModalWhenError("edit-category","#edit-category");
                $(document).on("click",".edit-modal-button",function(){
                    var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
                    var editModal = $("#edit-category");

                    editModal.find("form").first().find("input[name=target]").val(oldData.id);
                    $.each(languages,function(index,item) {
                        editModal.find("input[name="+item.code+"_name_edit]").val(oldData?.data?.language[item.code]?.name);
                    });
                    editModal.find("input[name=name]").val(oldData.name)

                    // set price if exists
                    if (oldData.price !== undefined) {
                        editModal.find("input[name=price_edit]").val(oldData.price);
                    }

                    if (oldData.image) {
                        $('#edit-image-preview').attr('src', '{{ files_asset_path("image-assets") }}' + '/' + oldData.image).show();
                        $('#edit-image-filename').text(oldData.image);
                    } else {
                        $('#edit-image-preview').hide();
                        $('#edit-image-filename').text('');
                    }

                    openModalBySelector("#edit-category");

                });

                $(document).on('click', '#edit-image-button', function(){
                    $('#edit-image-input').trigger('click');
                });

                $('#edit-image-input').on('change', function(e){
                    var file = this.files[0];
                    if(!file) return;
                    $('#edit-image-filename').text(file.name);
                    var reader = new FileReader();
                    reader.onload = function(e){
                        $('#edit-image-preview').attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(file);
                });
            });
        </script>
    @endpush
@endif
