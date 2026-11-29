<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Privacy Policy, Terms & Conditions and Help pages only held a couple of placeholder lines.
 * App stores need real text, so this fills them in - ONLY where the current text is still short (an admin-written page is never touched).
 * The wording is a sound starting point; have it reviewed for your business before relying on it, and edit it any time in Admin > Pages.
 */
return new class extends Migration
{
    public function up(): void
    {
        $pages = [
            'privacy-policy' => ['Privacy Policy', <<<'HTML'
<h2>1. Who we are</h2>
<p>Scrap Daddy ("we", "us") provides a doorstep scrap pickup service through this website and our mobile app. This policy explains what information we collect, why we collect it, and the choices you have.</p>

<h2>2. Information we collect</h2>
<ul>
<li><b>Account details:</b> your name, mobile number, e-mail address (optional) and a password, which we store only in scrambled (hashed) form.</li>
<li><b>Pickup details:</b> the items you want to sell, quantities, pickup address, PIN code, door / flat number, floor, landmark, preferred date and time, notes, and any photos you attach.</li>
<li><b>Location:</b> with your permission, your phone's approximate location, used only to fill in your city, PIN code and address and to check whether we serve your area. You can search for a place instead.</li>
<li><b>Orders and payments:</b> your order history, amounts, payment status and reward coins. Online payments are handled by our payment partner; we do not see or store your card or UPI PIN details.</li>
<li><b>Messages and notifications:</b> your OTP and order updates may be sent by WhatsApp or as push notifications. For push we keep a device token.</li>
<li><b>Support:</b> tickets, enquiries and feedback you send us.</li>
<li><b>Technical data:</b> device type, app version and basic logs needed to keep the service secure and working.</li>
</ul>

<h2>3. How we use it</h2>
<ul>
<li>To create your account, verify your number and keep it secure.</li>
<li>To plan, carry out and confirm your pickups, weigh your scrap and pay you.</li>
<li>To send OTPs, order status updates and payment confirmations.</li>
<li>To run rewards and referrals, answer support requests and improve the service.</li>
<li>To meet legal and accounting obligations.</li>
</ul>

<h2>4. Who we share it with</h2>
<p>We do not sell your personal information. We share only what is needed with: our pickup team (name, phone, address and items for your pickup), our payment provider, our messaging / notification providers (WhatsApp and Google Firebase), Google (for address search and maps), and authorities when the law requires it.</p>

<h2>5. How long we keep it</h2>
<p>We keep your information while your account is active and for as long as needed for orders, accounting and legal reasons. After that it is deleted or made anonymous.</p>

<h2>6. Your choices</h2>
<ul>
<li>You can update your name, e-mail and photo in your profile.</li>
<li>You can turn off location and notification permissions in your phone settings at any time. The service still works, you just type your address.</li>
<li>You can ask us to see, correct or delete your information, or to close your account, by writing to us (see Contact below). We will confirm the request and complete it within a reasonable time, keeping only what the law requires us to.</li>
</ul>

<h2>7. Security</h2>
<p>We use secure connections, hashed passwords and access controls to protect your information. No online service can be 100% secure, so please keep your password and OTPs private.</p>

<h2>8. Children</h2>
<p>Our service is not meant for children under 18, and we do not knowingly collect their information.</p>

<h2>9. Changes to this policy</h2>
<p>We may update this policy from time to time. The date at the bottom shows the latest version. If a change is important we will tell you in the app or by message.</p>

<h2>10. Contact</h2>
<p>Questions or requests about your privacy? Use our <a href="/contact-us">Contact us</a> page or the Help &amp; Support section in the app.</p>
HTML],
            'terms-and-conditions' => ['Terms & Conditions', <<<'HTML'
<h2>1. About these terms</h2>
<p>By using the Scrap Daddy website or app you agree to these terms. If you do not agree, please do not use the service.</p>

<h2>2. Our service</h2>
<p>Scrap Daddy arranges doorstep pickup of household and commercial scrap. Our team visits at the time you choose, weighs or counts the items in front of you and pays you for them. Pickup is available only in the areas (PIN codes) we serve.</p>

<h2>3. Your account</h2>
<ul>
<li>You must give correct details and keep your password and OTPs private.</li>
<li>You are responsible for activity on your account.</li>
<li>You must be at least 18 years old to book.</li>
</ul>

<h2>4. Booking and pickup</h2>
<ul>
<li>A booking is a request. It is confirmed when our team accepts it, and you will be told by notification or message.</li>
<li>Please be available at the pickup time and give a complete address (door number, floor and landmark help our team find you).</li>
<li>You can cancel a pickup before it is completed from your orders. If our team reaches you and the pickup cannot happen because the scrap is not ready or the address is wrong, we may ask you to rebook.</li>
</ul>

<h2>5. Prices, weighing and payment</h2>
<ul>
<li>Rates depend on the type, quality and condition of the scrap and on market prices. The final amount is set after weighing or counting at pickup.</li>
<li>Payment is made as shown in the app or on the order, by UPI, bank transfer, cash or another method we offer. Some orders may ask for an advance, with the balance after pickup.</li>
<li>Weighing is done on certified scales in front of you.</li>
</ul>

<h2>6. Reward coins and referrals</h2>
<p>Reward coins are added after a pickup is completed and paid in full, and can be used to reduce a later bill. Coins have no cash value, may expire as shown in your rewards history, and may be changed or withdrawn if we find misuse.</p>

<h2>7. What you may not give us</h2>
<p>Do not hand over hazardous or illegal material, including explosives, flammable or radioactive items, medical waste, or stolen goods. We may refuse any item and may stop the service for an account that breaks this rule.</p>

<h2>8. Using the app and website</h2>
<p>Do not misuse the service, try to break or overload it, or use it for anything unlawful. We may suspend accounts that do.</p>

<h2>9. Our responsibility</h2>
<p>We take care in providing the service, but we are not liable for indirect or consequential loss, or for delays caused by things outside our control. Nothing in these terms limits any right you have under law that cannot be limited.</p>

<h2>10. Changes and governing law</h2>
<p>We may update these terms and will show the latest version here. These terms are governed by the laws of India, and the courts at our registered location in India have jurisdiction.</p>

<h2>11. Contact</h2>
<p>Questions about these terms? Use our <a href="/contact-us">Contact us</a> page or Help &amp; Support in the app.</p>
HTML],
            'help-and-support' => ['Help & Support', <<<'HTML'
<h2>Book a pickup</h2>
<ol>
<li>Choose your items and quantities. If you cannot find an item, type it and add it yourself.</li>
<li>Check your pickup address, add door number and floor, and pick a date and time slot.</li>
<li>Add photos if you like, then confirm. Our team will accept your request shortly.</li>
</ol>

<h2>Track your pickup</h2>
<p>Open <b>My Orders</b> to see each pickup's status: submitted, confirmed, assigned and completed. You also get a notification and a message when the status changes.</p>

<h2>Payments</h2>
<p>You can pay online or as shown on your order. When a payment is received you get a notification. Your receipt is available from the order page.</p>

<h2>Reward coins</h2>
<p>Coins are added after a pickup is completed and paid. See your balance and history under <b>Rewards</b>, and use coins to reduce a later bill.</p>

<h2>Cancel or change a pickup</h2>
<p>You can cancel a pickup from <b>My Orders</b> before it is completed. To change the time or address, cancel it and book again, or contact us.</p>

<h2>Your account and data</h2>
<p>You can change your name, e-mail and photo in your profile. To change your mobile number you will verify the new number with an OTP. To ask us to delete your account and information, contact us using the options below and we will help you. See our <a href="/privacy-policy">Privacy Policy</a> for details.</p>

<h2>Need more help?</h2>
<ul>
<li>Read the <a href="/faqs">FAQs</a> for quick answers.</li>
<li>Reach us through the <a href="/contact-us">Contact us</a> page, by phone or WhatsApp, or raise a ticket in the app under Help &amp; Support.</li>
</ul>
HTML],
        ];

        foreach ($pages as $slug => [$title, $html]) {
            $row = DB::table('static_pages')->where('slug', $slug)->first();
            if (!$row) {
                DB::table('static_pages')->insert(['slug' => $slug, 'title' => $title, 'content' => $html, 'created_at' => now(), 'updated_at' => now()]);
            } elseif (strlen(strip_tags((string) $row->content)) < 600) {
                DB::table('static_pages')->where('slug', $slug)->update(['content' => $html, 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        // the text stays: it may have been edited since
    }
};
