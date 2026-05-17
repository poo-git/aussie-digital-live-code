<main id="main">
 <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact mt-100">
      <div class="container">
        <div class="section-title">
          <h2><span>Get in Touch</span> To Find Out More</h2>
          <?php echo $this->Flash->render(); ?>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <?php echo $this->Form->create('contact', ['url' => '/contact-us', "id" => "contact-form","class" => "email-form"]); ?>
              <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                <label class="white" for="label">Name</label>
                  <?php echo $this->Form->control('contact_name', ["class" => "form-control", "label" => false, "Placeholder" => "Name", "required" => "true"]); ?>
                </div>
                </div>
                <div class="col-md-6">
                <div class="form-group">
            <label class="white" for="label">Phone</label>
                  <?php echo $this->Form->control('contact_phone', ["class" => "form-control", "label" => false, "Placeholder" => "Phone Number"]); ?>
                </div>
                </div>
              
              <div class="col-md-6">
                <div class="form-group">
            <label class="white" for="label">Email*</label>
                  <?php echo $this->Form->control('contact_email', ["class" => "form-control", "label" => false, "Placeholder" => "Email", "required" => "true"]); ?>
                </div>
                </div>
              </div>
           <label class="white" for="label">Let's Discuss</label>
              <div class="form-group checkbb" style="overflow: hidden;">
                <?php echo $this->Form->textarea('contact_comment', ["class" => "form-control formInput", "label" => false, "Placeholder" => "Comment", "id" => "contact-comment", "required" => "true"]); ?>
            <div><?= $this->Recaptcha->display(); ?></div>
              </div>
              <div class="float-end"><button type="submit">Submit</button></div>
            </form>
          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->
</main>
