<footer class="landing-footer section-space light-bg" id="footer">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="footer-contain"><img class="img-fluid" src="{{ asset($content['footer']['logo']) }}" alt="">
                    <h2>{{ $content['footer']['text'] }}</h2>
                    <ul class="star-rate">
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                    </ul>
                    <div class="btn-footer">
                        @if (isset($content['footer']['left_btn_text']))
                            <a class="btn btn-lg btn-primary" target="_blank"
                                href="{{ $content['footer']['left_btn_url'] }}" data-bs-original-title=""
                                title="">{{ $content['footer']['left_btn_text'] }}</a>
                        @endif
                        @if (isset($content['footer']['middle_btn_text']))
                            <a class="btn btn-lg btn-secondary" target="_blank"
                                href="{{ $content['footer']['middle_btn_url'] }}" data-bs-original-title=""
                                title="">{{ $content['footer']['middle_btn_text'] }}</a>
                        @endif
                        @if (isset($content['footer']['right_btn_text']))
                            <a class="btn btn-lg btn-success" target="_blank"
                                href="{{ $content['footer']['right_btn_url'] }}" data-bs-original-title=""
                                title="">{{ $content['footer']['right_btn_text'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
