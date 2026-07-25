<div class="accordion-item mb-3 layout-card">
    <h2 class="accordion-header" id="heading-{{ $index }}">
        <button class="accordion-button collapsed bg-light-primary txt-primary active rounded-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#collapseicon-{{ $index }}" aria-expanded="false"
            aria-controls="collapseicon-{{ $index }}">
            {{ $banner['title'] ?? 'Layout Banner' }}
        </button>
    </h2>
    @if ($banner == null)
    <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse show"
        aria-labelledby="heading-{{ $index }}" data-bs-parent="#layoutBannersAccordion">
        @else
        <div id="collapseicon-{{ $index }}" class="accordion-collapse collapse"
            aria-labelledby="heading-{{ $index }}" data-bs-parent="#layoutBannersAccordion">
            @endif
            <div class="accordion-body">
                <div class="form-group row">
                    <label for="home[dashboard][banners][{{ $index }}][title]" class="col-md-2">Title<span
                            class="txt-danger">*</span></label>
                    <div class="col-md-10 mb-3">
                        <input class="form-control" type="text"
                            name="home[dashboard][banners][{{ $index }}][title]"
                            id="home[dashboard][banners][{{ $index }}][title]" placeholder="Enter Title"
                            value="{{ $banner['title'] ?? old('home[dashboard][banners][$index][title]') }}">
                        @error('home[dashboard][banners][{{ $index }}][title]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="home[dashboard][banners][{{ $index }}][image]" class="col-md-2">Image<span
                            class="txt-danger">*</span></label>
                    <div class="col-md-10 mb-3">
                        <input class="form-control" type="file"
                            id="home[dashboard][banners][{{ $index }}][image]"
                            name="home[dashboard][banners][{{ $index }}][image]">
                        @error('home[dashboard][banners][{{ $index }}][image]')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        <span class="help-text">*Upload image
                            size 650×480px
                            recommended</span>
                    </div>
                </div>
                @isset($banner['image'])
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-10 mb-3">
                            <div class="image-list">
                                <div class="image-list-detail">
                                    <div class="position-relative">
                                        <img src="{{ asset($banner['image']) }}" height="100px" id="{{ $banner['image'] }}"
                                            alt="crudImage" class="image-list-item">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endisset

                <div class="form-group row">
                    <label for="home[dashboard][banners][{{ $index }}][url]" class="col-md-2">Url<span
                            class="txt-danger">*</span></label>
                    <div class="col-md-10 mb-3">
                        <input class="form-control" type="text"
                            name="home[dashboard][banners][{{ $index }}][url]"
                            id="home[dashboard][banners][{{ $index }}][url]" placeholder="Enter Url"
                            value="{{ $banner['url'] ?? old('home[dashboard][banners][$index][url]') }}">
                        @error('home[dashboard][banners][{{ $index }}][url]')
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