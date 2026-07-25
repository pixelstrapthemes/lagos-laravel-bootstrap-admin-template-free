<div class="accordion-item mb-3 rounded-0">
    <h2 class="accordion-header" id="heading-{{ $index }}">
        <button class="accordion-button collapsed bg-light-primary txt-primary active rounded-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseicon-{{ $index }}" aria-expanded="false"
            aria-controls="collapseicon-{{ $index }}">
            {{ $banner['main_text'] ?? 'Design Assortment Banner' }}
        </button>
    </h2>
    @if ($banner == null)
    <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse show"
        aria-labelledby="heading-{{ $index }}" data-bs-parent="#design_assortmentBannersAccordion">
        @else
        <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse"
            aria-labelledby="heading-{{ $index }}" data-bs-parent="#design_assortmentBannersAccordion">
            @endif
            <div class="accordion-body">
                <div class="form-group row mb-3">

                    <label class="col-md-2 ">Title<span class="txt-danger">*</span></label>

                    <div class="col-md-10">
                        <input type="text" class="form-control"
                            name="core_feature[design_assortment][content][{{ $index }}][main_text]"
                            value="{{ $banner['main_text'] ?? '' }}" placeholder="Enter Text">
                        @error('core_feature[design_assortment][content][{{ $index }}][main_text]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label class="col-md-2 ">Description</label>
                    <div class="col-md-10">
                        <textarea class="form-control theme-scrollbar" name="core_feature[design_assortment][content][{{ $index }}][sub_text]"
                            placeholder="Enter Sub Text" id="core_feature[design_assortment][content][{{ $index }}][sub_text]" rows="2">{{ $banner['sub_text'] ?? '' }}</textarea>
                        @error('core_feature[design_assortment][content][{{ $index }}][sub_text]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row mb-3">

                    <label class="col-md-2 ">Image<span class="txt-danger">*</span></label>

                    <div class="col-md-10 mb-3">
                        <input type="file" class="form-control"
                            name="core_feature[design_assortment][content][{{ $index }}][image]">
                        @error('core_feature[design_assortment][content][{{ $index }}][image]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        <span class="help-text">*Upload image size 512×512px recommended</span>
                    </div>
                    @isset($content['core_feature']['design_assortment']['content'][$index]['image'])
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-10">
                                <div class="image-list">
                                    <div class="image-list-detail">
                                        <div class="position-relative">
                                            <img src="{{ asset($content['core_feature']['design_assortment']['content'][$index]['image']) }}"
                                                height="50px" alt="Svg Icon" class="image-list-item">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endisset
                </div>
                <div class="text-end">
                    <button type="button" class="btn btn-outline-danger remove-banner">Remove</button>
                </div>
            </div>
        </div>
    </div>