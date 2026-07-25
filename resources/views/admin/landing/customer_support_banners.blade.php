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
        aria-labelledby="heading-{{ $index }}" data-bs-parent="#customer_supportBannersAccordion">
        @else
        <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse"
            aria-labelledby="heading-{{ $index }}" data-bs-parent="#customer_supportBannersAccordion">
            @endif
            <div class="accordion-body">
                <div class="form-group row mb-3">
                    <label class="col-md-2 ">Title<span class="txt-danger">*</span></label>
                    <div class="col-md-10">
                        <input type="text" class="form-control"
                            name="frameworks[customer_support][{{ $index }}][title]"
                            value="{{ $banner['title'] ?? '' }}" placeholder="Enter Title">
                        @error('frameworks[customer_support][{{ $index }}][title]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label class="col-md-2 ">Svg Icon<span class="txt-danger">*</span></label>
                    <div class="col-md-10 mb-3">
                        <input type="file" class="form-control"
                            name="frameworks[customer_support][{{ $index }}][svg_img]">
                        @error('frameworks[customer_support][{{ $index }}][svg_img]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        <span class="help-text">*Upload image size 88×83px recommended</span>
                    </div>
                    @isset($content['frameworks']['customer_support'][$index]['svg_img'])
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-10">
                                <div class="image-list">
                                    <div class="image-list-detail">
                                        <div class="position-relative">
                                            <img src="{{ asset($content['frameworks']['customer_support'][$index]['svg_img']) }}"
                                                height="50px" alt="customer_support Image" class="image-list-item">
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