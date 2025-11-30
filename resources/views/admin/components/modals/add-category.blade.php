@if (admin_permission_by_name("admin.category.store"))
    <div id="add-category" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Add Category") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.category.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="language-tab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    @foreach ($languages as $item)
                                        <button class="nav-link @if (get_default_language_code() == $item->code) active @endif" id="modal-{{$item->name}}-tab" data-bs-toggle="tab" data-bs-target="#modal-{{$item->name}}" type="button" role="tab" aria-controls="modal-{{ $item->name }}" aria-selected="true">{{ $item->name }}</button>
                                    @endforeach

                                </div>
                            </nav>
                            <div class="tab-content" id="nav-tabContent">

                                @foreach ($languages as $item)
                                    @php
                                        $lang_code = $item->code;
                                    @endphp
                                    <div class="tab-pane @if (get_default_language_code() == $item->code) fade show active @endif" id="modal-{{ $item->name }}" role="tabpanel" aria-labelledby="modal-{{$item->name}}-tab">
                                        <div class="form-group">
                                            @include('admin.components.form.input',[
                                                'label'     => __("Name")."*",
                                                'name'      => $lang_code . "_name",
                                                'value'     => old($lang_code . "_name","")
                                            ])
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group mt-3">
                            <label class="form-label">{{ __('Image') }}</label>
                            <div class="upload-box d-flex align-items-center">
                                <button type="button" class="btn btn--base me-2" id="add-image-button" style="display:inline-flex;align-items:center;">
                                    <span class="me-2">📤</span>{{ __('Upload Image') }}
                                </button>
                                <span id="add-image-filename" class="text-muted"></span>
                            </div>

                        <div class="col-xl-12 col-lg-12 form-group mt-3">
                            @include('admin.components.form.input',[
                                'label' => __('Price'),
                                'label_after' => '*',
                                'name' => 'price',
                                'value' => old('price','0.00'),
                                'attributes' => ['type' => 'number', 'step' => '0.01', 'min' => '0']
                            ])
                        </div>
                            <input type="file" name="image" id="add-image-input" class="d-none" accept="image/*">
                            <div class="mt-3">
                                <img id="add-image-preview" src="" alt="" style="max-width:150px;max-height:150px;display:none;border-radius:6px;object-fit:cover;" />
                            </div>
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-between mt-4">
                            <button type="button" class="btn btn--danger modal-close">{{ __('Cancel') }}</button>
                            <button type="submit" class="btn btn--base">{{ __('Add') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            openModalWhenError("add-category","#add-category");

            $(document).on('click', '#add-image-button', function(){
                $('#add-image-input').trigger('click');
            });

            $('#add-image-input').on('change', function(e){
                var file = this.files[0];
                if(!file) return;
                $('#add-image-filename').text(file.name);
                var reader = new FileReader();
                reader.onload = function(e){
                    $('#add-image-preview').attr('src', e.target.result).show();
                }
                reader.readAsDataURL(file);
            });
        </script>
    @endpush
@endif
