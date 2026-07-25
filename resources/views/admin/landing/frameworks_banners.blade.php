<div class="accordion-item mb-3 frameworks-card">
    <h2 class="accordion-header" id="heading-{{ $index }}">
        <button class="accordion-button collapsed bg-light-primary txt-primary active rounded-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#collapseicon-{{ $index }}" aria-expanded="true"
            aria-controls="collapseicon-{{ $index }}">
            {{ $banner['title'] ?? 'New Banner' }}
        </button>
    </h2>
    @if ($banner == null)
    <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse show"
        aria-labelledby="heading-{{ $index }}" data-bs-parent="#frameworkBannersAccordion">
        @else
        <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse"
            aria-labelledby="heading-{{ $index }}" data-bs-parent="#frameworkBannersAccordion">
            @endif
            <div class="accordion-body">
                <div class="form-group row mb-3">
                    <label class="col-md-2 ">Title<span class="txt-danger">*</span></label>
                    <div class="col-md-10">
                        <input type="text" class="form-control"
                            name="frameworks[banners][{{ $index }}][title]"
                            value="{{ $banner['title'] ?? '' }}" placeholder="Enter Title">
                        @error('frameworks[banners][{{ $index }}][title]')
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
                            name="frameworks[banners][{{ $index }}][image]">
                        @error('frameworks[banners][{{ $index }}][image]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        <span class="help-text">*Upload image size 68×68px recommended</span>
                    </div>
                    @isset($content['frameworks']['banners'][$index]['image'])
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-10">
                                <div class="image-list">
                                    <div class="image-list-detail">
                                        <div class="position-relative">
                                            <img src="{{ asset($content['frameworks']['banners'][$index]['image']) }}"
                                                height="50px" alt="banners Image" class="image-list-item">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endisset
                </div>
                <div class="form-group row mb-3">
                    <label class="col-md-2 ">Description</label>
                    <div class="col-md-10">
                        <textarea class="form-control theme-scrollbar"
                            name="frameworks[banners][{{ $index }}][description]" placeholder="Enter Description">{{ $banner['description'] ?? '' }}</textarea>
                        @error('frameworks[banners][{{ $index }}][description]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="text-end">
                    <button type="button" class="btn btn-outline-danger remove-banner">Remove</button>
                </div>
            </div>
        </div>
    </div>