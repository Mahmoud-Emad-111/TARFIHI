@if (admin_permission_by_name("admin.subcategory.store"))
    <div id="add-subcategory" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Add Subcategory") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.subcategory.store') }}">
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
                                <div class="form-group">
                                    <label for="category_id">{{ __('Category') }} *</label>
                                    <select name="category_id" class="form--control select2-auto-tokenize">
                                        @foreach ($categories as $item)
                                            <option value="{{ $item->id }}"> {{ $item->data?->language?->$app_local?->name ?? $item->data?->language?->$default?->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @foreach ($languages as $item)
                                    @php
                                        $lang_code = $item->code;
                                    @endphp
                                    <div class="tab-pane @if (get_default_language_code() == $item->code) fade show active @endif" id="modal-{{ $item->name }}" role="tabpanel" aria-labelledby="modal-{{$item->name}}-tab">

                                        <div class="form-group">
                                            @include('admin.components.form.input',[
                                                'label'     => __("Name")."*",
                                                'name'      => $lang_code . "_name",
                                                'value'     => old($lang_code . "_name",$data->value->language->$lang_code->name ?? "")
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
            openModalWhenError("add-subcategory","#add-subcategory");
        </script>
    @endpush
@endif
