<?php
$f = content('features');
$tabs = [
    'popup'      => ['COD Popup Form', $f['popup']['desc']],
    'otp'        => ['OTP Verification', $f['otp']['desc'] . ' India (+91) only.'],
    'fees'       => ['COD Fee and Discounts', $f['fees']['desc']],
    'shipping'   => ['Dynamic Shipping', $f['shipping']['desc']],
    'prepaid'    => ['Prepaid Discounts', $f['prepaid']['desc']],
    'status'     => ['Order Tracking', $f['status']['desc']],
    'protection' => ['Fake Order Protection', $f['protection']['desc']],
    'dashboard'  => ['Analytics Dashboard', $f['dashboard']['desc']],
];
$icons = ['popup' => 'cursor', 'otp' => 'shield', 'fees' => 'tag', 'shipping' => 'truck', 'prepaid' => 'percent', 'status' => 'route', 'protection' => 'lock', 'dashboard' => 'chart'];
$keys = array_keys($tabs);
?>
<section class="brix-section brix-tour" id="product" aria-labelledby="brix-tour-title">
  <div class="brix-tour__glow" aria-hidden="true"></div>
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow brix-eyebrow--light"><b>02</b> Product tour</p>
        <h2 class="brix-h2 brix-tour__title" id="brix-tour-title">One app for every step of a <span class="brix-grad brix-grad--light">COD order.</span></h2>
      </div>
      <p class="brix-lead brix-tour__lead" data-reveal>Pick a feature to see it work. Every screen here is clickable, and every number is sample data.</p>
    </div>

    <div class="brix-tour__ui" data-tour>
      <div class="brix-tour__tabs" role="tablist" aria-label="BRIX COD features" aria-orientation="vertical">
        <?php foreach ($keys as $i => $k): ?>
        <button type="button" class="brix-tour__tab" role="tab" id="tour-tab-<?= $k ?>" aria-controls="tour-panel-<?= $k ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" data-tour-tab="<?= $k ?>">
          <span class="brix-tour__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="brix-tour__tico"><?= icon($icons[$k]) ?></span>
          <span class="brix-tour__tname"><?= e($tabs[$k][0]) ?></span>
          <span class="brix-tour__tdesc"><?= e($tabs[$k][1]) ?></span>
          <span class="brix-tour__timer" aria-hidden="true"><i></i></span>
        </button>
        <?php endforeach; ?>
      </div>

      <div class="brix-tour__window">
        <div class="brix-tour__bar">
          <span class="brix-dots" aria-hidden="true"><i></i><i></i><i></i></span>
          <span class="brix-tour__url"><?= icon('lock') ?> BRIX COD · <span data-tour-crumb>COD Popup Form</span></span>
          <span class="brix-chip brix-chip--dark">Sample data</span>
        </div>
        <div class="brix-tour__panels">

          <!-- 1 popup -->
          <div class="brix-tour__panel is-active" role="tabpanel" id="tour-panel-popup" aria-labelledby="tour-tab-popup" data-panel="popup">
            <div class="brix-tp-popup">
              <div class="brix-tp-popup__page" aria-hidden="true">
                <div class="brix-tp-popup__img"><svg viewBox="0 0 120 120"><path d="M38 22 52 15q8 9 16 0l14 7 18 18-10 12-6-6v58H36V46l-6 6-10-12z" fill="#A78BFA"/><path d="M52 15q8 20 16 0" fill="none" stroke="#fff" stroke-width="2.4"/></svg></div>
                <i class="brix-sk"></i><i class="brix-sk brix-sk--s"></i>
                <span class="brix-tp-popup__price">₹1,299</span>
                <span class="brix-tp-popup__buy">Buy with COD</span>
              </div>
              <div class="brix-tp-popup__modal">
                <div class="brix-tp-popup__mhead"><b>Cash on Delivery</b><span><?= icon('x') ?></span></div>
                <div class="brix-tp-popup__grid">
                  <div class="brix-ui-field"><span>Phone</span><b>+91 98XXX XXX10</b></div>
                  <div class="brix-ui-field"><span>Full name</span><b>Priya S.</b></div>
                  <div class="brix-ui-field brix-tp-popup__wide"><span>Address</span><b>12, MG Road, Pune</b></div>
                  <div class="brix-ui-field brix-ui-field--ok"><span>PIN code</span><b>411001 <?= icon('check') ?></b></div>
                  <div class="brix-ui-field"><span>City</span><b>Pune</b></div>
                </div>
                <div class="brix-tp-popup__review">
                  <div class="brix-ui-sum"><span>Order total</span><span>₹1,299</span></div>
                  <div class="brix-ui-sum"><span>COD fee</span><span>₹49</span></div>
                  <div class="brix-ui-sum brix-ui-sum--total"><span>To pay on delivery</span><span>₹1,348</span></div>
                </div>
                <button type="button" class="brix-tp-btn" data-tour-action="place">Place COD Order</button>
              </div>
              <div class="brix-tp-toast" data-tour-toast><?= icon('check') ?> <span>Order #1042 created in Shopify as <b>Cash on Delivery</b></span></div>
            </div>
          </div>

          <!-- 2 otp -->
          <div class="brix-tour__panel" role="tabpanel" id="tour-panel-otp" aria-labelledby="tour-tab-otp" data-panel="otp" hidden>
            <div class="brix-tp-otp">
              <div class="brix-tp-otp__card">
                <span class="brix-tp-otp__icon"><?= icon('message') ?></span>
                <b>Verify your number</b>
                <p>We sent a 6-digit code to <strong>+91 98XXX XXX10</strong></p>
                <div class="brix-tp-otp__boxes" aria-hidden="true"><?php foreach ([4, 8, 1, 7, 2, 9] as $i => $d): ?><i style="--i:<?= $i ?>"><span><?= $d ?></span></i><?php endforeach; ?></div>
                <p class="brix-tp-otp__ok"><?= icon('check') ?> Verified. The order can be placed.</p>
                <button type="button" class="brix-tp-btn brix-tp-btn--ghost" data-tour-action="otp"><?= icon('refresh') ?> Run the check again</button>
              </div>
              <ul class="brix-tp-notes">
                <li><span class="brix-chip">India (+91) only</span></li>
                <li><?= icon('check') ?> One-time code sent by SMS</li>
                <li><?= icon('check') ?> Order placed only after the code is entered</li>
                <li><?= icon('check') ?> OTP limits stop repeated requests</li>
                <li><?= icon('check') ?> Outside India, the COD form works without OTP</li>
              </ul>
            </div>
          </div>

          <!-- 3 fees -->
          <div class="brix-tour__panel" role="tabpanel" id="tour-panel-fees" aria-labelledby="tour-tab-fees" data-panel="fees" hidden>
            <div class="brix-tp-split" data-tp-fees>
              <div class="brix-tp-settings">
                <p class="brix-tp-h">COD fee</p>
                <div class="brix-seg" role="radiogroup" aria-label="Fee type">
                  <button type="button" role="radio" aria-checked="true" data-fee-type="fixed">Fixed</button>
                  <button type="button" role="radio" aria-checked="false" data-fee-type="pct">Percentage</button>
                </div>
                <label class="brix-tp-range"><span>Amount <output data-fee-val>₹49</output></span><input type="range" class="brix-range" min="0" max="100" value="49" data-fee-range aria-label="COD fee amount"></label>
                <p class="brix-tp-h">Discounts</p>
                <label class="brix-switch-row"><input type="checkbox" class="brix-switch" data-cart-disc checked> Cart discount 5% over ₹1,000</label>
                <div class="brix-tp-coupon"><span>Coupon code</span><b>SAVE10</b><small>10% · capped at ₹100</small><input type="checkbox" class="brix-switch" data-coupon aria-label="Apply coupon"></div>
              </div>
              <div class="brix-tp-summary">
                <p class="brix-tp-h">Order review (shopper sees)</p>
                <div class="brix-ui-sum"><span>Subtotal</span><span>₹2,499</span></div>
                <div class="brix-ui-sum brix-ui-sum--muted" data-row-cart><span>Cart discount</span><span data-out-cart>−₹125</span></div>
                <div class="brix-ui-sum brix-ui-sum--muted" data-row-coupon hidden><span>Coupon SAVE10</span><span data-out-coupon>−₹100</span></div>
                <div class="brix-ui-sum"><span>COD fee</span><span data-out-fee>₹49</span></div>
                <div class="brix-ui-sum brix-ui-sum--total"><span>Total on delivery</span><span data-out-total>₹2,423</span></div>
              </div>
            </div>
          </div>

          <!-- 4 shipping -->
          <div class="brix-tour__panel" role="tabpanel" id="tour-panel-shipping" aria-labelledby="tour-tab-shipping" data-panel="shipping" hidden>
            <div class="brix-tp-split brix-tp-split--wide">
              <div>
                <p class="brix-tp-h">Shipping rules</p>
                <div class="brix-tp-rules" role="radiogroup" aria-label="Shipping rules">
                  <?php foreach ([['Zone', 'North-East states', '₹99'], ['PIN code', 'Starts with 4110', '₹39'], ['Weight', 'Over 2 kg', '+₹40'], ['Order value', 'Over ₹999', 'Free']] as $i => [$type, $rule, $rate]): ?>
                  <button type="button" class="brix-tp-rule" role="radio" aria-checked="<?= $i === 1 ? 'true' : 'false' ?>">
                    <span class="brix-tp-rule__type"><?= e($type) ?></span><span><?= e($rule) ?></span><b><?= e($rate) ?></b>
                  </button>
                  <?php endforeach; ?>
                </div>
              </div>
              <div>
                <p class="brix-tp-h">Delivery date</p>
                <div class="brix-tp-dates" role="radiogroup" aria-label="Delivery date" data-tp-dates></div>
                <p class="brix-tp-h">Time slot</p>
                <div class="brix-tp-slots" role="radiogroup" aria-label="Time slot">
                  <button type="button" role="radio" aria-checked="true">9 AM – 12 PM</button>
                  <button type="button" role="radio" aria-checked="false">12 – 3 PM</button>
                  <button type="button" role="radio" aria-checked="false">3 – 6 PM</button>
                </div>
              </div>
            </div>
          </div>

          <!-- 5 prepaid -->
          <div class="brix-tour__panel" role="tabpanel" id="tour-panel-prepaid" aria-labelledby="tour-tab-prepaid" data-panel="prepaid" hidden>
            <div class="brix-tp-split" data-tp-prepaid>
              <div class="brix-tp-cards">
                <p class="brix-tp-h">Product page</p>
                <div class="brix-tp-paycard is-on"><span class="brix-tp-paycard__tag" data-pp-tag>5% off</span><b>Pay Online</b><span data-pp-price>₹2,374</span><small><s>₹2,499</s> · you save <span data-pp-save>₹125</span></small></div>
                <div class="brix-tp-paycard"><b>Cash on Delivery</b><span>₹2,499</span><small>Pay when the parcel arrives</small></div>
              </div>
              <div class="brix-tp-settings">
                <p class="brix-tp-h">Prepaid discount</p>
                <label class="brix-tp-range"><span>Percentage <output data-pp-pct>5%</output></span><input type="range" class="brix-range" min="0" max="20" value="5" data-pp-range aria-label="Prepaid discount percentage"></label>
                <div class="brix-tp-coupon"><span>Maximum cap</span><b>₹150</b></div>
                <p class="brix-tp-h">Mode</p>
                <div class="brix-seg" role="radiogroup" aria-label="Discount mode">
                  <button type="button" role="radio" aria-checked="true">Shopify Function</button>
                  <button type="button" role="radio" aria-checked="false">Show-only</button>
                </div>
                <label class="brix-switch-row"><input type="checkbox" class="brix-switch" checked> Shiprocket prepaid code</label>
              </div>
            </div>
          </div>

          <!-- 6 status -->
          <div class="brix-tour__panel" role="tabpanel" id="tour-panel-status" aria-labelledby="tour-tab-status" data-panel="status" hidden>
            <div class="brix-tp-split brix-tp-split--wide" data-tp-status>
              <div class="brix-tp-table">
                <div class="brix-tp-table__head"><span>Order</span><span>Shopper</span><span>Status</span></div>
                <?php foreach ([['#1041', 'Rahul M.', 'Delivered', 'green'], ['#1042', 'Priya S.', 'Shipped', 'blue'], ['#1043', 'Ananya R.', 'Shipped', 'blue'], ['#1044', 'Kiran P.', 'RTO', 'red'], ['#1045', 'Sana K.', 'Cancelled', 'gray'], ['#1046', 'Dev T.', 'Refunded', 'amber']] as [$id, $n, $s, $tone]): ?>
                <div class="brix-tp-table__row" data-order="<?= e($id) ?>"><span><?= e($id) ?></span><span><?= e($n) ?></span><span class="brix-pill brix-pill--<?= $tone ?>"><?= e($s) ?></span></div>
                <?php endforeach; ?>
              </div>
              <div class="brix-tp-feed">
                <p class="brix-tp-h"><?= icon('webhook') ?> Webhook activity</p>
                <ul data-feed>
                  <li><b>#1041</b> Delivered <small>2 min ago</small></li>
                  <li><b>#1044</b> RTO <small>18 min ago</small></li>
                </ul>
                <button type="button" class="brix-tp-btn brix-tp-btn--ghost" data-tour-action="webhook"><?= icon('webhook') ?> Simulate webhook</button>
              </div>
            </div>
          </div>

          <!-- 7 protection -->
          <div class="brix-tour__panel" role="tabpanel" id="tour-panel-protection" aria-labelledby="tour-tab-protection" data-panel="protection" hidden>
            <div class="brix-tp-guard" data-tp-guard>
              <div class="brix-tp-limits">
                <div><span><?= icon('message') ?></span><b>OTP limit</b><small>Caps how often a code can be requested</small></div>
                <div><span><?= icon('phone') ?></span><b>Per-phone limit</b><small>Caps orders from one number</small></div>
                <div class="is-hot"><span><?= icon('globe') ?></span><b>Per-IP limit</b><small>Caps orders from one connection</small><em data-ip-count>0 / 3</em></div>
              </div>
              <div class="brix-tp-log">
                <div class="brix-tp-log__head"><b>Order attempts</b><button type="button" class="brix-tp-btn brix-tp-btn--sm" data-tour-action="attempt">Send test order</button></div>
                <ul data-attempts><li class="brix-tp-log__empty">Send a few test orders from the same IP.</li></ul>
                <p class="brix-tp-hash"><?= icon('lock') ?> Stored as <code>9f2c…e81a</code>, never as the plain phone number</p>
              </div>
            </div>
          </div>

          <!-- 8 dashboard -->
          <div class="brix-tour__panel" role="tabpanel" id="tour-panel-dashboard" aria-labelledby="tour-tab-dashboard" data-panel="dashboard" hidden>
            <div class="brix-tp-dash" data-tp-dash>
              <div class="brix-tp-dash__top">
                <div class="brix-seg" role="radiogroup" aria-label="Date range">
                  <button type="button" role="radio" aria-checked="true" data-days="7">7 days</button>
                  <button type="button" role="radio" aria-checked="false" data-days="30">30 days</button>
                  <button type="button" role="radio" aria-checked="false" data-days="90">90 days</button>
                </div>
                <span class="brix-tp-tz"><?= icon('clock') ?> Shop time zone: Asia/Kolkata</span>
              </div>
              <div class="brix-tp-kpis">
                <div><small>COD orders</small><b data-kpi="orders">184</b></div>
                <div><small>OTP verified</small><b data-kpi="verified">161</b></div>
                <div><small>Prepaid</small><b data-kpi="prepaid">43</b></div>
                <div><small>Delivered</small><b data-kpi="delivered">149</b></div>
              </div>
              <div class="brix-tp-dash__grid">
                <div class="brix-tp-chart"><p class="brix-tp-h">Orders per day</p><div class="brix-tp-chart__bars" data-bars></div></div>
                <div class="brix-tp-ship"><p class="brix-tp-h"><?= icon('truck') ?> Shipping</p><div class="brix-tp-ship__row"><span>Shipping collected</span><b data-kpi="ship">₹7,360</b></div><div class="brix-tp-ship__row"><span>Free shipping orders</span><b data-kpi="free">58</b></div><div class="brix-tp-ship__row"><span>Most used rule</span><b>PIN 4110xx</b></div></div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
