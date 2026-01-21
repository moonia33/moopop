<div class="modal fade" id="moopopModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{l s='Contact' mod='moopop'}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{l s='Close' d='Shop.Theme.Actions'}"></button>
      </div>

      <div class="modal-body">
        <div class="alert d-none" id="moopopAlert" role="alert"></div>

        <form id="moopopForm" novalidate>
          <input type="hidden" name="token" value="{$moopop_token|escape:'htmlall':'UTF-8'}">
          <input type="hidden" name="source_label" id="moopopSourceLabel" value="">
          <input type="hidden" name="source_url" id="moopopSourceUrl" value="">

          <div class="mb-3">
            <label class="form-label" for="moopopName">{l s='Name' mod='moopop'}</label>
            <input class="form-control" type="text" id="moopopName" name="name" autocomplete="name">
          </div>

          <div class="mb-3">
            <label class="form-label" for="moopopEmail">{l s='Email' mod='moopop'}</label>
            <input class="form-control" type="email" id="moopopEmail" name="email" required autocomplete="email">
          </div>

          <div class="mb-3">
            <label class="form-label" for="moopopPhone">{l s='Phone' mod='moopop'}</label>
            <input class="form-control" type="text" id="moopopPhone" name="phone" autocomplete="tel">
          </div>

          <div class="mb-3">
            <label class="form-label" for="moopopMessage">{l s='Message' mod='moopop'}</label>
            <textarea class="form-control" id="moopopMessage" name="message" rows="4" required></textarea>
          </div>

          <div class="moopop-hp" aria-hidden="true">
            <label for="moopopWebsite">Website</label>
            <input type="text" id="moopopWebsite" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="moopopGdpr" name="gdpr" value="1" required>
            <label class="form-check-label" for="moopopGdpr">{l s='I consent to the processing of my personal data.' mod='moopop'}</label>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" id="moopopSubmit">{l s='Send' mod='moopop'}</button>
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{l s='Atšaukti' d='Shop.Theme.Actions'}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
