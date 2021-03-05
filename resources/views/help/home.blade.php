@extends('help.layouts.new_layout')
@section('content')
            <div class="container">
                <div class="pt-3 pb-4 mb-4 border-bottom">
                    <div class="row">
                        <div class="col-lg-6">
                            <h2 class="heading h2 font-weight-bold">Introduction</h2>
                            <p>Hey there! You’re looking at the theme’s official documentation. Flexible, ready to use UI components, plugins which will bring you so much closer to your end goals. Let’s dive in.</p>

                            <a href="http://getbootstrap.com/docs/4.1/getting-started/introduction" target="_blank">Open Bootstrap Docs</a>

                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-9">

                        <h3 id="get-your-license">Get your license</h3>

                        <p>First of all, in order to get started, you will have to get your license in order to use Purpose. Click the button below and then proceed to the next steps or <a href="https://themes.getbootstrap.com/licenses/" target="_blank">click here to learn more about the license types</a> offered
                            by Bootstrap Marketplace.
                            <br />
                            <br />
                            <a href="https://themes.getbootstrap.com/product/purpose-website-ui-kit/" target="_blank" class="btn btn-sm btn-primary btn-circle btn-icon d-none d-lg-inline-flex">
                                <span class="btn-inner--icon"><i class="fas fa-shopping-cart"></i></span>
                                <span class="btn-inner--text">Purchase now</span>
                            </a>
                        </p>

                        <h3 id="starter-template">Starter template</h3>

                        <p>This basic template is a guideline for how to structure your pages when building with our theme. Included below are all the necessary bits for using the theme’s CSS and JS.</p>

                        <div class="highlight"><pre><code class="language-html" data-lang="html">
&lt;!doctype html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;meta charset="utf-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"&gt;

    &lt;title&gt;Hello World&lt;/title&gt;

    &lt;!-- Fonts --&gt;
    &lt;link href="https://fonts.googleapis.com/css?Nunito:300,400,600,700,800"&gt;

    &lt;!--  CSS (including Bootstrap) --&gt;
    &lt;link type="text/css" href="/assets/css/theme.css" rel="stylesheet"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;main class="main"&gt;...&lt;/main&gt;

    &lt;!-- Bootstrap JS --&gt;
    &lt;script src="/assets/vendor/jquery/jquery.min.js"&gt;&lt;/script&gt;
    &lt;script src="/assets/vendor/popper/popper.min.js"&gt;&lt;/script&gt;
    &lt;script src="/assets/vendor/bootstrap/js/bootstrap.min.js"&gt;&lt;/script&gt;

    &lt;!-- FontAwesome 5 --&gt;
    &lt;script src="assets/vendor/fontawesome/js/fontawesome-all.min.js"&gt;&lt;/script&gt;

    &lt;!--  JS --&gt;
    &lt;script src="/assets/js/theme.js"&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;
</code></pre>
                        </div>

                    </div>

                    <div class="col-lg-3 d-none d-lg-inline-block border-left">
                        <div class="sidebar-sticky" data-toggle="sticky">
                            <ul class="section-nav">
                                <li class="toc-entry toc-h3"><a href="#get-your-license">Get your license</a>
                                </li>
                                <li class="toc-entry toc-h3"><a href="#starter-template">Starter template</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    @endsection
