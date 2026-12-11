{**
 * m4p_homebrands
 *
 * @author    Modules4Presta <contact@modules4presta.io>
 * @copyright 2026 Nice Code sp. z o.o. (Modules4Presta)
 * @license   https://opensource.org/licenses/MIT MIT License
 *}
<section class="m4p-brands" aria-labelledby="m4p-brands-title">
  <div class="m4p-brands__head">
    <h2 class="m4p-brands__title" id="m4p-brands-title">{l s='Producers' d='Modules.M4phomebrands.Shop'}</h2>
    <a class="m4p-brands__all" href="{$m4p_brands_all|escape:'html':'UTF-8'}">
      {l s='All producers' d='Modules.M4phomebrands.Shop'}
      <svg class="m4p-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </a>
  </div>
  {* The second set repeats the first for a seamless loop and is hidden from assistive tech; the script adds more copies of it when one set is narrower than the strip. *}
  <div class="m4p-brands__marquee" data-marquee>
    <div class="m4p-brands__track">
      {foreach from=[false, true] item=copy}
        <ul class="m4p-brands__set"{if $copy} aria-hidden="true"{else} aria-label="{l s='Producers' d='Modules.M4phomebrands.Shop'}"{/if}>
          {foreach from=$m4p_brands item=brand}
            <li>
              <a class="m4p-brands__logo" href="{$brand.link|escape:'html':'UTF-8'}"{if $copy} tabindex="-1"{/if}>
                {if $brand.logo}
                  <img src="{$brand.logo|escape:'html':'UTF-8'}" width="456" height="306" alt="{$brand.name|escape:'html':'UTF-8'}" loading="lazy">
                {else}
                  {$brand.name|escape:'html':'UTF-8'}
                {/if}
              </a>
            </li>
          {/foreach}
        </ul>
      {/foreach}
    </div>
  </div>
</section>
