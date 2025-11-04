@extends('Layaut.component')
@section('content')

  <section id="cont-modal-1" class="cont-modal-1" onclick="closeModal()">
      <iframe id="modal-video" src="" width="960" height="540" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
  </section>

  @include('Layaut.header-index')

  <section id="hero" class="d-flex align-items-center">
    <div class="container-fluid" data-aos="fade-up">
      <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 pt-3 pt-lg-0 order-2 order-lg-1 d-flex flex-column justify-content-center">
          <h1>Kyvos LLC</h1>
          <h2>Discover the steps to get your solar energy system</h2>
          <div><a href="#about" class="btn-get-started scrollto">Get Started</a></div> 
        </div>
        <div style="background-color: #fff" class="col-xl-4 col-lg-6 order-1 order-lg-2 hero-img cont-form-hero" data-aos="zoom-in" data-aos-delay="150">
          <form>
              <h3>Would you like to receive more information?</h3>
              <input type="text" name="" placeholder="Full Name">
              <input type="text" name="" placeholder="Phone">
              <input type="text" name="" placeholder="Email">
              <input type="text" name="" placeholder="ID Number">
              <a href="#about" class="btn-get-started scrollto">Submit</a>
          </form>
        </div>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

<!-- ======= Features Section ======= -->
<section id="pasos" class="features">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Steps to Get Your Solar System</h2>
      <p>At <strong>Kyvos LLC</strong>, we guide you through every stage of your transition to solar energy, from the initial assessment to system activation. These are the steps to harness the power of the sun and reduce your electricity costs.</p>
    </div>

    <div class="row">
      <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column align-items-lg-center">
        <div class="icon-box mt-5 mt-lg-0" data-aos="fade-up" data-aos-delay="100">
          <i class="bx bx-sun"></i>
          <h4>Energy Evaluation & Assessment</h4>
          <p>We analyze your energy consumption and property conditions (roof, orientation, available space) to design the most efficient solar solution for your home or business.</p>
          <div class="cont-btns">
            <a href="#" class="f-btn" onclick="">Watch Informative Video</a>
            <a href="#contact" class="f-btn" style="margin-left: 10px;">Request Evaluation</a>
          </div>
        </div>

        <div class="icon-box mt-5" data-aos="fade-up" data-aos-delay="200">
          <i class="bx bx-cog"></i>
          <h4>Professional Design & Installation</h4>
          <p>We create your personalized solar system design and carry out the installation using certified equipment and specialized technicians to guarantee maximum efficiency and durability.</p>
          <div class="cont-btns">
            <a href="#contact" class="f-btn">Schedule Installation</a>
          </div>
        </div>

        <div class="icon-box mt-5" data-aos="fade-up" data-aos-delay="300">
          <i class="bx bx-line-chart"></i>
          <h4>Monitoring & Maintenance</h4>
          <p>You can track your solar energy production in real time. We also offer preventive maintenance plans to ensure optimal performance of your system.</p>
          <div class="cont-btns">
            <a href="#" class="f-btn" onclick="">View Demo</a>
          </div>
        </div>
      </div>

      <div class="image col-lg-6 order-1 order-lg-2" data-aos="zoom-in" data-aos-delay="100">
        <img src="{{asset('img/instalacion.png')}}" alt="Solar Panel Installation" class="img-fluid" style="cursor: pointer;" onclick="openModal('https://player.vimeo.com/video/123456789')">
      </div>
    </div>
  </div>
</section>
<!-- End Features Section -->


<!-- ======= Counts Section ======= -->
<section id="counts" class="counts">
  <div class="container">
    <div class="row counters">
      <div class="col-lg-3 col-6 text-center">
        <span data-toggle="counter-up">10</span>
        <p>Years of Experience</p>
      </div>

      <div class="col-lg-3 col-6 text-center">
        <span data-toggle="counter-up">250+</span>
        <p>Completed Projects</p>
      </div>

      <div class="col-lg-3 col-6 text-center">
        <span data-toggle="counter-up">1200</span>
        <p>Panels Installed</p>
      </div>

      <div class="col-lg-3 col-6 text-center">
        <span data-toggle="counter-up">100%</span>
        <p>Satisfied Clients</p>
      </div>
    </div>
  </div>
</section>
<!-- End Counts Section -->


<!-- ======= About Section ======= -->
<section id="about" class="about">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 order-1 order-lg-2" data-aos="zoom-in" data-aos-delay="150">
        <img src="{{asset('img/about.png')}}" class="img-fluid" alt="About Kyvos LLC">
      </div>
      <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1 content" data-aos="fade-right">
        <h3>Who We Are</h3>
        <p>
          <strong>Kyvos LLC</strong> is a company dedicated to the design, installation, and maintenance of photovoltaic solar systems in the United States and Latin America.  
          We are passionate about driving the transition to clean, efficient, and sustainable energy, helping homes and businesses reduce their electricity costs and carbon footprint.
        </p>
        <a href="#contact" class="read-more">Request a Quote <i class="icofont-long-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>
<!-- End About Section -->


<!-- ======= Services Section ======= -->
<section id="servicios" class="services section-bg">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Services</h2>
      <p>Discover the solutions that <strong>Kyvos LLC</strong> has for you.</p>
    </div>

    <div class="row">
      <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
        <div class="icon-box iconbox-blue">
          <i class="bx bx-home"></i>
          <h4><a href="#">Residential Solar Energy</a></h4>
          <p>Reduce your electricity bill and increase your property’s value with a custom solar energy system.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="200">
        <div class="icon-box iconbox-yellow">
          <i class="bx bx-building"></i>
          <h4><a href="#">Commercial Solar Systems</a></h4>
          <p>Optimize your company’s energy consumption and profitability with renewable energy solutions.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="300">
        <div class="icon-box iconbox-green">
          <i class="bx bx-wrench"></i>
          <h4><a href="#">Maintenance & Monitoring</a></h4>
          <p>We provide preventive, corrective, and remote monitoring services to ensure your solar panels operate at maximum performance.</p>
        </div>
      </div>
    </div>

  </div>
</section>
<!-- End Services Section -->


<!-- ======= FAQ Section ======= -->
<section id="faq" class="faq">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Frequently Asked Questions</h2>
      <p>Find answers to the most common questions about solar energy and our services.</p>
    </div>

    <div class="faq-list">
      <ul>
        <li data-aos="fade-up" data-aos-delay="100">
          <i class="bx bx-help-circle icon-help"></i>
          <a data-toggle="collapse" class="collapse" href="#faq-list-1">How much can I save by installing solar panels?<i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
          <div id="faq-list-1" class="collapse show" data-parent=".faq-list">
            <p>Savings depend on your system size and current energy usage. On average, our clients reduce their electric bills by 60% to 90% monthly.</p>
          </div>
        </li>

        <li data-aos="fade-up" data-aos-delay="200">
          <i class="bx bx-help-circle icon-help"></i>
          <a data-toggle="collapse" href="#faq-list-2" class="collapsed">How long does a solar system last?<i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
          <div id="faq-list-2" class="collapse" data-parent=".faq-list">
            <p>Solar panels typically last between 25 and 30 years with minimal maintenance and guaranteed performance.</p>
          </div>
        </li>

        <li data-aos="fade-up" data-aos-delay="300">
          <i class="bx bx-help-circle icon-help"></i>
          <a data-toggle="collapse" href="#faq-list-3" class="collapsed">What maintenance do solar panels require?<i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
          <div id="faq-list-3" class="collapse" data-parent=".faq-list">
            <p>They only need occasional cleaning and inspection of connections a few times per year to maintain maximum efficiency.</p>
          </div>
        </li>

        <li data-aos="fade-up" data-aos-delay="400">
          <i class="bx bx-help-circle icon-help"></i>
          <a data-toggle="collapse" href="#faq-list-4" class="collapsed">Does Kyvos LLC handle the entire process?<i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
          <div id="faq-list-4" class="collapse" data-parent=".faq-list">
            <p>Yes. We handle everything — analysis, design, permits, installation, monitoring, and maintenance.</p>
          </div>
        </li>
      </ul>
    </div>

  </div>
</section>
<!-- End FAQ Section -->


<!-- ======= Contact Section ======= -->
<section id="contact" class="contact section-bg">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Contact</h2>
      <p>Get in touch with us for a quote or more information about our solar energy services.</p>
    </div>

    <div class="row">
      <div class="col-lg-6">
        <div class="info-box mb-4">
          <i class="bx bx-map"></i>
          <h3>Address</h3>
          <p>40025 Fremont Blvd Apt 817, Fremont, CA 94538</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="info-box  mb-4">
          <i class="bx bx-envelope"></i>
          <h3>Email</h3>
          <p>info@kyvosllc.com</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="info-box  mb-4">
          <i class="bx bx-phone-call"></i>
          <h3>Phone</h3>
          <p>+1 (904) 899-3235</p>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6">
        <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps?q=40025+Fremont+Blvd,+Fremont,+CA+94538&output=embed" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
      </div>

      <div class="col-lg-6">
        <form action="forms/contact.php" method="post" role="form" class="php-email-form">
          <div class="form-row">
            <div class="col-md-6 form-group">
              <input type="text" name="name" class="form-control" id="name" placeholder="Name" required />
            </div>
            <div class="col-md-6 form-group">
              <input type="email" class="form-control" name="email" id="email" placeholder="Email" required />
            </div>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required />
          </div>
          <div class="form-group">
            <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
          </div>
          <div class="text-center"><button type="submit">Send Message</button></div>
        </form>
      </div>
    </div>
  </div>
</section>
<!-- End Contact Section -->

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  @include('Layaut.fooder-index')

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>
  <div id="preloader"></div>

@endsection
