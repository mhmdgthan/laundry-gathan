<footer>
    <!-- Footer Start-->
    <div class="footer-area footer-padding">
        <div class="container">
            <div class="row d-flex justify-content-between">
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                    <div class="single-footer-caption mb-50">
                        <div class="footer-logo mb-35">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('assets/img/logo/' .$company->logo) }}" alt="">
                            </a>
                        </div>
                        <div class="footer-tittle">
                            <div class="footer-pera">
                                <p>{{ $company->description }}</p>
                            </div>
                        </div>
                        <!-- social (sementara statis, bisa ditambah di tabel kalau perlu) -->
                        <div class="footer-social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
                    <div class="single-footer-caption mb-50">
                        <div class="footer-tittle">
                            <h4>Layanan</h4>
                            <ul>
                                <li><a href="#">- Cuci Kering</a></li>
                                <li><a href="#">- Layanan Setrika</a></li>
                                <li><a href="#">- Layanan Binatu</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
                    <div class="single-footer-caption mb-50">
                        <div class="footer-tittle">
                            <h4>Hubungi kami</h4>
                            <ul>
                                <li class="number"><a href="#">{{ $company->phone }}</a></li>
                                <li><a href="mailto:{{ $company->email }}">{{ $company->email }}</a></li>
                                <li><a href="#">{{ $company->address }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- footer-bottom area -->
    <div class="footer-bottom-area section-bg2" data-background="assets/img/gallery/footer-bg.png">
        <div class="container">
            <div class="footer-border">
                <div class="row d-flex align-items-center">
                    <div class="col-xl-12">
                        <div class="footer-copy-right text-center">
                            <p>{{ $company->footer_text }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End-->
</footer>
