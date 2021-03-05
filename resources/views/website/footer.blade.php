
<section class="slice slice-lg">
    <div class="container">

        <div class="row">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="card bg-gradient-dark shadow shadow-lg--hover border-0 position-relative zindex-100">
                    <div class="card-body py-5">
                        <div class="d-flex align-items-start">
                            <div class="icon">
                                <i class="fas fa-question-square text-white"></i>
                            </div>
                            <div class="icon-text">
                                <h3 class="text-white h4">24/7 Customer Support</h3>
                                <p class="text-white mb-0">We listen to your concerns and support you whenever</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="card bg-gradient-secondary shadow shadow-lg--hover border-0 position-relative zindex-100">
                    <div class="card-body py-5">
                        <div class="d-flex align-items-start">
                            <div class="icon text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="icon-text">
                                <h3 class="h4">1 month free trial period</h3>
                                <p class="mb-0">Use our system customized for your needs for free for a month: talk to us <strong class="text-dark">support@shulesoft.com </strong> or <strong class="text-dark">+255754406004</strong>
                                </p>
                                <a href="{{url('join-now')}}" class="alert alert-news" data-toggle="tooltip" data-original-title="Start Now">
                                    <span class="badge badge-pill badge-warning">New</span>
                                    <span class="alert-content">Start Now</span>
                                    <i class="far fa-angle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

<footer class="footer footer-dark bg-gradient-primary footer-rotate">
    <div class="container">
        <div class="row pt-md">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <a href="{{url('')}}">
                    <img src="{{url('template/assets/img/brand/white.png')}}" alt="Footer logo" style="height: 70px;">
                </a>
                <p class="text-sm"></p>
            </div>
            <div class="col-lg-2 col-6 hidden-sm hidden-md ml-lg-auto mb-5 mb-lg-0">

            </div>
            <div class="col-lg-2 col-6 col-sm-4 mb-5 mb-lg-0">
                <h6 class="heading mb-3">About</h6>
                <ul class="list-unstyled text-small">
                    <li><a href="{{url('website#ss_features')}}">Features</a>
                    </li>
                    <li><a href="{{url('privacy')}}">Privacy</a>
                    </li>
                    <li><a href="https://www.instagram.com/explore/tags/safariyashulesoft/" target="_blank"  data-src="">#SafariYaShuleSoft</a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-2 col-sm-4 mb-5 mb-lg-0">
                <h6 class="heading mb-3">Company</h6>
                <ul class="list-unstyled">
                    <li><a href="http://www.inetstz.com/about" target="_blank">About</a>
                    </li>
                    <li><a href="http://bit.do/shulesoft_career" target="_blank">Career</a>
                    </li>
                    <li><a href="http://www.inetstz.com/contact-us" target="_blank">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row align-items-center justify-content-md-between py-4 mt-4 delimiter-top">
            <div class="col-md-6">
                <div class="copyright text-sm font-weight-bold text-center text-md-left">
                    &copy; {{date('Y')}} <a href="http://inetstz.com/" class="font-weight-bold" target="_blank">INETS Co Ltd</a>. All rights reserved.
                </div>
            </div>
            <div class="col-md-6">
                <ul class="nav justify-content-center justify-content-md-end mt-3 mt-md-0">
                    <li class="nav-item">
                        <a class="nav-link" href="https://twitter.com/shulesoft" target="_blank">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="https://instagram.com/shulesoft_" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://facebook.com/shulesoft" target="_blank">
                            <i class="fab fa-facebook"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>


<!-- Core -->
<script src="{{url('template/assets/vendor/popper/popper.min.js')}}" async></script>
<script src="{{url('template/assets/vendor/bootstrap/bootstrap.min.js')}}" async></script>
<script src="{{url('template/assets/vendor/sticky-kit/sticky-kit.min.js')}}" async></script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/lozad/dist/lozad.min.js" ></script>




<!-- Page plugins -->
<script src="{{url('template/assets/vendor/highlight/js/highlight.min.js')}}" async></script>
<script src="{{url('template/assets/vendor/fancybox/js/jquery.fancybox.min.js')}}" ></script>
<script src="{{url('public/sweetalert2.all.js')}}"></script>


@yield('page-footer')

<!-- Theme JS -->
<!--<script src="{{url('template/assets/js/theme.min.js')}}" defer></script>-->
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-104437451-1"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-104437451-1');

    $(".fancybox").fancybox({});

    const observer = lozad(); // lazy loads elements with default selector as '.lozad'
    observer.observe();
</script>

<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/2801781.js" async></script>
<!-- End of HubSpot Embed Code -->
<!-- Step 1: Create the containing elements. -->

<section id="auth-button"></section>
<section id="view-selector"></section>
<section id="timeline"></section>

<!-- Step 2: Load the library. -->

<script>
(function(w,d,s,g,js,fjs){
  g=w.gapi||(w.gapi={});g.analytics={q:[],ready:function(cb){this.q.push(cb)}};
  js=d.createElement(s);fjs=d.getElementsByTagName(s)[0];
  js.src='https://apis.google.com/js/platform.js';
  fjs.parentNode.insertBefore(js,fjs);js.onload=function(){g.load('analytics')};
}(window,document,'script'));
</script>
<script>
gapi.analytics.ready(function() {

  // Step 3: Authorize the user.

  var CLIENT_ID = '614990663215-uodgs6e9b7n4t1hrst6k0aja23btd72q.apps.googleusercontent.com';

  gapi.analytics.auth.authorize({
    container: 'auth-button',
    clientid: CLIENT_ID,
  });

  // Step 4: Create the view selector.

  var viewSelector = new gapi.analytics.ViewSelector({
    container: 'view-selector'
  });

  // Step 5: Create the timeline chart.

  var timeline = new gapi.analytics.googleCharts.DataChart({
    reportType: 'ga',
    query: {
      'dimensions': 'ga:date',
      'metrics': 'ga:sessions',
      'start-date': '30daysAgo',
      'end-date': 'yesterday',
    },
    chart: {
      type: 'LINE',
      container: 'timeline'
    }
  });

  // Step 6: Hook up the components to work together.

  gapi.analytics.auth.on('success', function(response) {
    viewSelector.execute();
  });

  viewSelector.on('change', function(ids) {
    var newIds = {
      query: {
        ids: ids
      }
    }
    timeline.set(newIds).execute();
  });
});
</script>
</body>


</html>