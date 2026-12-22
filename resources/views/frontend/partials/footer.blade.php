<section class="footer-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <div class="footer-abt">
                    <h5 class="footer-abt-h5">Real Estate Story</h5> 
                    <div class="footer-abt-p">
                        {!! $setting->description !!}
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="footer-abt">
                    <h5 class="footer-abt-h5">Contact Us</h5>
                    <ul class="footer-contact-info">
                        <li>
                            <i class="far fa-envelope"></i><a href="mailto:{{$setting->email}}">{{$setting->email}}</a>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i><a href="tel:{{$setting->phone}}">{{$setting->phone}}</a>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>{{$setting->address}}
                        </li>
                    </ul>
                    <ul class="footer-social-list clear" aria-label="Social media links">
                        <li><a href="{{ $setting->facebook ?: '#' }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i><span>Facebook</span></a></li>
                        <li><a href="{{ $setting->twitter ?: '#' }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i><span>Twitter</span></a></li>
                        <li><a href="{{ $setting->linkedin ?: '#' }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i><span>LinkedIn</span></a></li>
                        <li><a href="{{ $setting->instagram ?: '#' }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i><span>Instagram</span></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="footer-abt">
                    <h5 class="footer-abt-h5">Quick Links</h5>
                    <ul class="footer-quick-link-ul">
                        <li><a href="{{route('fe.about')}}" target="_blank"><i class="fas fa-chevron-right"></i>About Us</a></li>
                        <li><a href="{{route('fe.contact')}}"><i class="fas fa-chevron-right"></i>Contact Us</a></li>
                        <li><a href="{{route('fe.faq')}}"><i class="fas fa-chevron-right"></i>FAQ</a></li>
                        <li><a href="{{route('fe.blogs')}}"><i class="fas fa-chevron-right"></i>Blog</a></li>
                        <li><a href="{{route('fe.properties')}}"><i class="fas fa-chevron-right"></i>Properties</a></li>
                        <li><a href="{{route('fe.conditions')}}"><i class="fas fa-chevron-right"></i>Terms & Conditions</a></li>
                        <li><a href="{{route('fe.policy')}}"><i class="fas fa-chevron-right"></i>Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="footer-abt popular-posts">
                    <h5 class="footer-abt-h5">Our Location</h5>

                    {!! $setting->map_location!!}
                </div>
            </div>

        </div>
    </div>
</section>

<section class="copyright-section">
    <div class="container">
        <div class="row copyright-row">
            <div class="col-lg-8">
                <p class="copy-right">{{$setting->copyright_text}} </p>
            </div>
            <div class="col-lg-4">
                <p class="design-develop">Mr Incognito</p>
            </div>
        </div>
    </div>
</section>