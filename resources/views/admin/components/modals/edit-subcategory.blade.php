@if (admin_permission_by_name("admin.subcategory.update"))
    <div id="edit-category" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Subcategory") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.subcategory.update') }}">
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
                                    <div class="col-xl-12 col-lg-12 form-group">
                                        <select name="category_id" class="form--control select2-auto-tokenize" required>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->id }}"> {{ @$item->data?->language?->$app_local?->name ?? $item->data?->language?->$default?->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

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
                                                    'placeholder' => __("Enter name"),
                                                ])
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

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
                        editModal.find("input[name="+item.code+"_name_edit]").val(oldData?.data.language[item.code]?.name);
                    });
                    editModal.find("select[name=category_id]").val(oldData.category_id).trigger('change');
                    editModal.find("input[name=name]").val(oldData.name)
                    openModalBySelector("#edit-category");

                });
            });
        </script>
    @endpush
@endif
