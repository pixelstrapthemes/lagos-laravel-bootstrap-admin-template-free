<div class="accordion-item mb-3 rounded-0">
    <h2 class="accordion-header" id="heading-{{ $index }}">
        <button class="accordion-button collapsed bg-light-primary txt-primary active rounded-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseicon-{{ $index }}" aria-expanded="false"
            aria-controls="collapseicon-{{ $index }}">
            {{ $banner['title'] ?? 'Feature Banner' }}
        </button>
    </h2>
    @if ($banner == null)
    <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse show"
        aria-labelledby="heading-{{ $index }}" data-bs-parent="#core_featureBannersAccordion">
        @else
        <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse"
            aria-labelledby="heading-{{ $index }}" data-bs-parent="#core_featureBannersAccordion">
            @endif
            <div class="accordion-body">
                <div class="form-group row mb-3">

                    <label class="col-md-2 ">Title<span class="txt-danger">*</span></label>

                    <div class="col-md-10">
                        <input type="text" class="form-control"
                            name="core_feature[banners][{{ $index }}][title]"
                            value="{{ $banner['title'] ?? '' }}" placeholder="Enter Title">
                        @error('core_feature[banners][{{ $index }}][title]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label class="col-md-2 ">Description</label>
                    <div class="col-md-10">
                        <textarea class="form-control theme-scrollbar" name="core_feature[banners][{{ $index }}][description]"
                            placeholder="Enter Description" id="core_feature[banners][{{ $index }}][description]" rows="2">{{ $banner['description'] ?? '' }}</textarea>
                        @error('core_feature[banners][{{ $index }}][description]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row mb-3">

                    <label class="col-md-2 ">Svg Icon<span class="txt-danger">*</span></label>

                    <div class="col-md-10 mb-3">
                        <input class="form-control" type="file"
                            id="core_feature[banners][{{ $index }}][svg_icon]"
                            name="core_feature[banners][{{ $index }}][svg_icon]">
                        @error('core_feature[banners][{{ $index }}][svg_icon]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        <span class="help-text">*Upload image
                            size 24×24pxpx
                            recommended</span>
                    </div>
                    @isset($content['core_feature']['banners'][$index]['svg_icon'])
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-10">
                                <div class="image-list">
                                    <div class="image-list-detail">
                                        <div class="position-relative">
                                            <img src="{{ asset($content['core_feature']['banners'][$index]['svg_icon']) }}"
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