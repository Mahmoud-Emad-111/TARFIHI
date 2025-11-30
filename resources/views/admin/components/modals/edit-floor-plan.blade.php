@if (admin_permission_by_name("admin.floor-plan.update"))
    <div id="edit-floor-plan" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Floor Plan") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.floor-plan.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                        @include('admin.components.form.hidden-input',[
                            'name'          => 'target',
                            'value'         => old('target'),
                        ])
                        <div class="row">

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
                                                    'label'         => __('Title'),
                                                    'label_after'   => '*',
                                                    'name'          => $item->code . "_title_edit",
                                                    'value'         => old($item->code . "_title_edit"),
                                                ])
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="">{{ __('Property title') }}</label>
                                <select name="property_id" class="form--control">
                                    @foreach ($properties as $item)
                                        <option value="{{ $item->id }}">{{ $item->data?->language?->$app_local?->title ?? $item->data?->language?->$default?->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'         => __("Bedrooms")."*",
                                    'name'          => "bedrooms",
                                    'value'         => old("bedrooms"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'         => __("Bathrooms")."*",
                                    'name'          => "bathrooms",
                                    'value'         => old("bathrooms"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'         => __("Sqft")."*",
                                    'name'          => "sqft",
                                    'value'         => old("sqft"),
                                ])
                            </div>

                            <div class="col-xl-12 col-lg-12 form-group">
                                @include('admin.components.form.input-file',[
                                    'label'             => __("Image")."*",
                                    'name'              => "image",
                                    'class'             => "file-holder",
                                    'old_files_path'    => files_asset_path("property-image"),
                                    'old_files'         => old("old_image"),
                                ])
                            </div>

                        </div>

                        <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-between mt-4">
                            <button type="button" class="btn btn--danger modal-close">{{ __("Cancel") }}</button>
                            <button type="submit" class="btn btn--base">{{ __("Update") }}</button>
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
                openModalWhenError("edit-floor-plan","#edit-floor-plan");
                $(document).on("click",".edit-modal-button",function(){


                    var oldData = JSON.parse($(this).parents("tr").attr("data-item"));

                    var editModal = $("#edit-floor-plan");

                    console.log(oldData.property_id);


                    editModal.find("form").first().find("input[name=target]").val(oldData.id);
                    editModal.find("input[name=bedrooms]").val(oldData.bedrooms)
                    editModal.find("input[name=bathrooms]").val(oldData.bathrooms)
                    editModal.find("input[name=sqft]").val(oldData.sqft)
                    editModal.find("select[name=property_id]").val(oldData.property_id).trigger('change');
                    editModal.find("input[name=image]").attr("data-preview-name",oldData.image);
                    fileHolderPreviewReInit("#edit-floor-plan input[name=image]");


                    $.each(languages,function(index,item) {
                        editModal.find("input[name="+item.code+"_title_edit]").val(oldData?.data.language[item.code]?.title);
                    });
                    editModal.find("input[name=title]").val(oldData.title)

                    openModalBySelector("#edit-floor-plan");

                });
            });
        </script>
    @endpush
@endif
