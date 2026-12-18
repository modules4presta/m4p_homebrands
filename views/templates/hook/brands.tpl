{**
 * m4p_homebrands
 *
 * @author    Modules4Presta <contact@modules4presta.io>
 * @copyright 2026 Nice Code sp. z o.o. (Modules4Presta)
 * @license   https://opensource.org/licenses/MIT MIT License
 *}
<section class="m4p-brands"{if $m4p_brands_title} aria-labelledby="m4p-brands-title"{else} aria-label="{l s='Producers' d='Modules.M4phomebrands.Shop'}"{/if}>
  {if $m4p_brands_title || $m4p_brands_link_text}
    <div class="m4p-brands__head">
      {if $m4p_brands_title}<h2 class="m4p-brands__title" id="m4p-brands-title">{$m4p_brands_title|escape:'html':'UTF-8'}</h2>{/if}
      {if $m4p_brands_link_text}
        <a class="m4p-brands__all" href="{$m4p_brands_all|escape:'html':'UTF-8'}">
          {$m4p_brands_link_text|escape:'html':'UTF-8'}
          <svg class="m4p-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      {/if}
    </div>
  {/if}
  {* The second set repeats the first for a seamless loop and is hidden from assistive tech; the script adds more copies of it when one set is narrower than the strip. *}
  <div class="m4p-brands__marquee" data-marquee data-speed="{$m4p_brands_speed|intval}">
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
