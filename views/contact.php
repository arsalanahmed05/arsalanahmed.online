<!-- ================= CONTACT ================= -->
<section class="contact">
  <div class="contact-left">
    <p class="section-label">Contact</p>
    <h1 class="page-title split">Tell me what <span class="serif">you want to move.</span></h1>
    <p class="page-intro">Share the product, quantity and market. I'll reply with the next steps and a rough plan.</p>

    <div class="contact-info">
      <div>
        <h4>Email</h4>
        <a href="mailto:info@arsalanahmed.online" class="link-line">info@arsalanahmed.online</a>
      </div>
      <div>
        <h4>Markets</h4>
        <p>United States · Canada · United Kingdom · Middle East</p>
      </div>
    </div>
  </div>

  <form class="contact-form" action="/mail/send.php" method="post" novalidate>
    <div class="field">
      <label for="f-name">Your name</label>
      <input id="f-name" name="name" type="text" required autocomplete="name">
    </div>
    <div class="field">
      <label for="f-email">Email</label>
      <input id="f-email" name="email" type="email" required autocomplete="email">
    </div>
    <div class="field">
      <label for="f-company">Company or brand</label>
      <input id="f-company" name="company" type="text" autocomplete="organization">
    </div>
    <div class="field">
      <label for="f-market">Your market</label>
      <select id="f-market" name="market">
        <option>United States</option>
        <option>Canada</option>
        <option>United Kingdom</option>
        <option>Middle East</option>
        <option>Other</option>
      </select>
    </div>

    <fieldset class="field chips">
      <legend>What do you need?</legend>
      <label><input type="checkbox" name="services[]" value="Sourcing"><span>Sourcing</span></label>
      <label><input type="checkbox" name="services[]" value="Apparel manufacturing"><span>Apparel manufacturing</span></label>
      <label><input type="checkbox" name="services[]" value="Freight"><span>Freight</span></label>
      <label><input type="checkbox" name="services[]" value="E-commerce setup"><span>E-commerce setup</span></label>
    </fieldset>

    <div class="field field-full">
      <label for="f-msg">Project details</label>
      <textarea id="f-msg" name="message" rows="5" required placeholder="Product, quantity, target date..."></textarea>
    </div>

    <!-- spam trap: keep hidden -->
    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
    <input type="hidden" name="ts" value="">

    <button type="submit" class="btn btn-light magnetic" data-cursor="Send">Send brief</button>
    <p class="form-status" role="status"></p>
  </form>
</section>
