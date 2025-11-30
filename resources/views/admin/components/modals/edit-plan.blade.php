@if (admin_permission_by_name("admin.plan.update"))
    <div id="edit-plan" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Plan") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.plan.update') }}">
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
                                                'label'         => __('Type'),
                                                'label_after'   => '*',
                                                'name'          => $item->code . "_type_edit",
                                                'value'         => old($item->code . "_type_edit"),
                                                'placeholder' => __("Enter type"),
                                            ])

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'type'          => 'number',
                                'label'         => __("Amount")."* <span class='text--secondary'> (" . __('put 0 for free') . ") </span>",
                                'name'          => "price",
                                'value'         => old("price"),
                                'placeholder' => __("Enter amount"),
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Expiration Days")."* <span class='text--secondary'> (".__('put 0 for lifetime').") </span>",
                                'name'          => "expiration_date",
                                'value'         => old("expiration_date"),
                                'placeholder' => __("Enter number of expiration days"),
                                'type'          => 'number',
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            <label for="tag">{{ __('Expiration Days') }}*</label>
                            <select name="expiration_day" class="form--control select2-auto-tokenize">
                                <option value="d">{{ __('Days') }}</option>
                                <option value="m">{{ __('Month') }}</option>
                                <option value="y">{{ __('Year') }}</option>
                            </select>

                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Property Listing")."*",
                                'name'          => "property_listing",
                                'value'         => old("property_listing"),
                                'placeholder' => __("Enter Property listing"),
                                'type'          => 'number',
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Quantity")."*",
                                'name'          => "listings",
                                'value'         => old("listings"),
                                'placeholder' => __("Enter Quantity"),
                                'type'          => 'number',
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Featured Property")."*",
                                'name'          => "featured_property",
                                'value'         => old("featured_property"),
                                'placeholder' => __("Enter featured property"),
                                'type'          => 'number',
                            ])
                        </div>

                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            <label for="tag">{{ __('Most Popular') }}</label>
                            <select name="tag" id="tag" class="form--control">
                                <option value="0">{{ __('Yes') }}</option>
                                <option value="1">{{ __('No') }}</option>
                            </select>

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
                openModalWhenError("edit-plan","#edit-plan");
                $(document).on("click",".edit-modal-button",function(){
                    var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
                    var editModal = $("#edit-plan");

                    editModal.find("form").first().find("input[name=target]").val(oldData.id);

                    editModal.find("input[name=name]").val(oldData.name)
                    editModal.find("input[name=price]").val(parseFloat(oldData.price).toFixed(2))
                    editModal.find("input[name=expiration_date]").val(oldData.expiration_date)
                    editModal.find("select[name=expiration_day]").val(oldData.expiration_day).trigger('change');
                    editModal.find("input[name=property_listing]").val(oldData.property_listing)
                    editModal.find("input[name=listings]").val(oldData.listings)
                    editModal.find("input[name=featured_property]").val(oldData.featured_property)
                    editModal.find("select[name=tag]").val(oldData.tag).trigger('change');

                    $.each(languages,function(index,item) {
                        editModal.find("input[name="+item.code+"_type_edit]").val(oldData?.type.language[item.code]?.type);
                    });
                    editModal.find("input[name=type]").val(oldData.type)


                    openModalBySelector("#edit-plan");

                });
            });
        </script>
    @endpush
@endif
