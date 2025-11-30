@if (admin_permission_by_name("admin.floor-plan.store"))
    <div id="floor-plan-add" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Add New Floor Plan") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ setRoute('admin.floor-plan.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-10-none">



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
                                                'label'     => __("Title")."*",
                                                'name'      => $lang_code . "_title",
                                                'value'     => old($lang_code . "_title")
                                            ])
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>




                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            <label for="">{{ __('Property title') }}</label>
                            <select name="property_id" class="form--control select2-auto-tokenize" id="">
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
                                'type'          => "number",
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Bathrooms")."*",
                                'name'          => "bathrooms",
                                'value'         => old("bathrooms"),
                                'type'          => "number",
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
                                'old_files_path'    => files_asset_path("site-section"),
                                'old_files'         => $data->value->items->image ?? "",
                            ])
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-between mt-4">
                            <button type="button" class="btn btn--danger modal-close">{{ __("Cancel") }}</button>
                            <button type="submit" class="btn btn--base">{{ __("Add") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            openModalWhenError("floor-plan-add","#floor-plan-add");

        </script>
    @endpush
@endif
