<?php

namespace Database\Seeders;

use App\Models\Domain;
use App\Models\EmailSetting;
use Illuminate\Database\Seeder;

class EmailSettingSeeder extends Seeder
{
    public function run(): void
    {
        $b2bBody = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <title>Headless CMS – B2B Enquiry Received</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body, html { margin: 0; padding: 0; background-color: #F4F7F9; font-family: Arial, sans-serif; }
    .email-wrapper { background-color: #F4F7F9; padding: 40px 16px; }
    .email-container { max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 32px rgba(159,160,160,0.12); }

    /* Header */
    .header { background-color: #ABDBDC; padding: 36px 48px 30px; text-align: center; }
    .header img { height: 48px; width: auto; display: block; margin: 0 auto; }

    /* Hero band */
    .hero-band { background-color: #2C2A28; padding: 20px 48px; text-align: center; }
    .hero-band p { font-family: 'Manrope', Arial, sans-serif; font-size: 12px; font-weight: 700; color: #ABDBDC; letter-spacing: 2px; text-transform: uppercase; margin: 0; }

    /* Body */
    .body-content { padding: 44px 48px 32px; }
    .greeting { font-family: 'Manrope', Arial, sans-serif; font-size: 22px; font-weight: 700; color: #2C2A28; margin: 0 0 20px; }
    .body-text { font-family: Arial, sans-serif; font-size: 15px; color: #5A5856; line-height: 1.75; margin: 0 0 28px; }

    /* Steps box */
    .steps-box { background-color: #F4F7F9; border-radius: 14px; padding: 28px 32px; margin-bottom: 32px; border-left: 4px solid #ABDBDC; }
    .steps-title { font-family: 'Manrope', Arial, sans-serif; font-size: 11px; font-weight: 700; color: #9FA0A0; letter-spacing: 2px; text-transform: uppercase; margin: 0 0 18px; }
    .step-item { display: flex; align-items: flex-start; margin-bottom: 14px; }
    .step-item:last-child { margin-bottom: 0; }
    .step-dot { width: 22px; height: 22px; border-radius: 50%; background-color: #F3BEB5; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; margin-right: 14px; margin-top: 1px; }
    .step-dot span { font-family: 'Manrope', Arial, sans-serif; font-size: 11px; font-weight: 800; color: #FFFFFF; }
    .step-text { font-family: Arial, sans-serif; font-size: 14px; color: #3C3A38; line-height: 1.55; }

    /* CTA */
    .cta-wrap { text-align: center; margin-bottom: 36px; }
    .cta-btn { display: inline-block; background-color: #ABDBDC; color: #FFFFFF; font-family: 'Manrope', Arial, sans-serif; font-size: 14px; font-weight: 700; letter-spacing: 1.5px; text-transform: lowercase; text-decoration: none; padding: 14px 36px; border-radius: 50px; }

    .divider { border: none; border-top: 1px solid #EAF0F1; margin: 0 48px 32px; }

    .closing { font-family: Arial, sans-serif; font-size: 14px; color: #5A5856; line-height: 1.7; padding: 0 48px 48px; }
    .closing .sign-off { font-family: 'Manrope', Arial, sans-serif; font-weight: 700; color: #2C2A28; font-size: 15px; }

    /* Footer */
    .footer { background-color: #2C2A28; padding: 28px 48px; text-align: center; }
    .footer img { height: 28px; width: auto; display: block; margin: 0 auto 12px; }
    .footer-links { margin-bottom: 12px; }
    .footer-links a { font-family: Arial, sans-serif; font-size: 12px; color: #9FA0A0; text-decoration: none; margin: 0 10px; }
    .footer-copy { font-family: Arial, sans-serif; font-size: 11px; color: #5A5856; }

    @media (max-width: 600px) {
      .header, .body-content, .closing { padding-left: 28px; padding-right: 28px; }
      .hero-band { padding-left: 28px; padding-right: 28px; }
      .steps-box { padding: 20px; }
      .divider { margin-left: 28px; margin-right: 28px; }
      .footer { padding-left: 28px; padding-right: 28px; }
    }
  </style>
</head>
<body>
  <div class="email-wrapper">
    <div class="email-container">

      <!-- Header -->
      <div class="header">
        <span style="font-family:'Manrope',Arial,sans-serif;font-size:28px;font-weight:800;color:#2C2A28;letter-spacing:-0.5px;">Headless CMS</span>
      </div>

      <!-- Hero band -->
      <div class="hero-band">
        <p>&#x1F4E9; &nbsp;your enquiry has been received&nbsp; &#x1F4E9;</p>
      </div>

      <!-- Body -->
      <div class="body-content">
        <p class="greeting">hi {{contact_person}}! &#x1F44B;</p>
        <p class="body-text">
          thanks for reaching out to Headless CMS — we've received your enquiry from <strong>{{company_name}}</strong> and we're already on it.
        </p>
        <p class="body-text">
          our team will review your message and get back to you with everything you need to take the next step.
        </p>

        <!-- Steps -->
        <div class="steps-box">
          <p class="steps-title">what happens next</p>
          <div class="step-item">
            <div class="step-dot"><span>1</span></div>
            <div class="step-text">our team reviews your enquiry and business context</div>
          </div>
          <div class="step-item">
            <div class="step-dot"><span>2</span></div>
            <div class="step-text">we'll reach out within <strong>2–3 business days</strong> to discuss next steps</div>
          </div>
          <div class="step-item">
            <div class="step-dot"><span>3</span></div>
            <div class="step-text">then we figure out how to grow together &#x1F331;</div>
          </div>
        </div>

        <!-- CTA -->
        <div class="cta-wrap">
          <a href="https://example.com" class="cta-btn">visit example.com</a>
        </div>
      </div>

      <hr class="divider" />

      <!-- Closing -->
      <div class="closing">
        <p>we look forward to learning more about {{company_name}} — speak soon!</p>
        <p>
          warmly,<br/>
          <span class="sign-off">the Headless CMS team</span>
        </p>
      </div>

      <!-- Footer -->
      <div class="footer">
        <span style="font-family:'Manrope',Arial,sans-serif;font-size:16px;font-weight:800;color:#FFFFFF;letter-spacing:-0.3px;">Headless CMS</span>
        <div class="footer-links">
          <a href="https://example.com">example.com</a>
          <a href="mailto:hello@example.com">hello@example.com</a>
        </div>
        <div class="footer-copy">&copy; 2026 Headless CMS. all rights reserved.</div>
      </div>

    </div>
  </div>
</body>
</html>
HTML;

        $kolBody = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <title>Headless CMS – KOL Application Received</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body, html { margin: 0; padding: 0; background-color: #F9F6F4; font-family: Arial, sans-serif; }
    .email-wrapper { background-color: #F9F6F4; padding: 40px 16px; }
    .email-container { max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 32px rgba(159,160,160,0.12); }

    /* Header */
    .header { background-color: #F3BEB5; padding: 36px 48px 30px; text-align: center; }
    .header img { height: 48px; width: auto; display: block; margin: 0 auto; }

    /* Hero band */
    .hero-band { background-color: #ABDBDC; padding: 20px 48px; text-align: center; }
    .hero-band p { font-family: 'Manrope', Arial, sans-serif; font-size: 13px; font-weight: 600; color: #FFFFFF; letter-spacing: 1.5px; text-transform: uppercase; margin: 0; }

    /* Body */
    .body-content { padding: 44px 48px 32px; }
    .greeting { font-family: 'Manrope', Arial, sans-serif; font-size: 22px; font-weight: 700; color: #2C2A28; margin: 0 0 20px; }
    .body-text { font-family: Arial, sans-serif; font-size: 15px; color: #5A5856; line-height: 1.75; margin: 0 0 28px; }

    /* Steps box */
    .steps-box { background-color: #F9F6F4; border-radius: 14px; padding: 28px 32px; margin-bottom: 32px; border-left: 4px solid #F3BEB5; }
    .steps-title { font-family: 'Manrope', Arial, sans-serif; font-size: 11px; font-weight: 700; color: #9FA0A0; letter-spacing: 2px; text-transform: uppercase; margin: 0 0 18px; }
    .step-item { display: flex; align-items: flex-start; margin-bottom: 14px; }
    .step-item:last-child { margin-bottom: 0; }
    .step-dot { width: 22px; height: 22px; border-radius: 50%; background-color: #ABDBDC; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; margin-right: 14px; margin-top: 1px; }
    .step-dot span { font-family: 'Manrope', Arial, sans-serif; font-size: 11px; font-weight: 800; color: #FFFFFF; }
    .step-text { font-family: Arial, sans-serif; font-size: 14px; color: #3C3A38; line-height: 1.55; }

    /* CTA */
    .cta-wrap { text-align: center; margin-bottom: 36px; }
    .cta-btn { display: inline-block; background-color: #F3BEB5; color: #FFFFFF; font-family: 'Manrope', Arial, sans-serif; font-size: 14px; font-weight: 700; letter-spacing: 1.5px; text-transform: lowercase; text-decoration: none; padding: 14px 36px; border-radius: 50px; }

    .divider { border: none; border-top: 1px solid #F0EDEA; margin: 0 48px 32px; }

    .closing { font-family: Arial, sans-serif; font-size: 14px; color: #5A5856; line-height: 1.7; padding: 0 48px 48px; }
    .closing .sign-off { font-family: 'Manrope', Arial, sans-serif; font-weight: 700; color: #2C2A28; font-size: 15px; }

    /* Footer */
    .footer { background-color: #2C2A28; padding: 28px 48px; text-align: center; }
    .footer img { height: 28px; width: auto; display: block; margin: 0 auto 12px; }
    .footer-links { margin-bottom: 12px; }
    .footer-links a { font-family: Arial, sans-serif; font-size: 12px; color: #9FA0A0; text-decoration: none; margin: 0 10px; }
    .footer-copy { font-family: Arial, sans-serif; font-size: 11px; color: #5A5856; }

    @media (max-width: 600px) {
      .header, .body-content, .closing { padding-left: 28px; padding-right: 28px; }
      .hero-band { padding-left: 28px; padding-right: 28px; }
      .steps-box { padding: 20px; }
      .divider { margin-left: 28px; margin-right: 28px; }
      .footer { padding-left: 28px; padding-right: 28px; }
    }
  </style>
</head>
<body>
  <div class="email-wrapper">
    <div class="email-container">

      <!-- Header -->
      <div class="header">
        <span style="font-family:'Manrope',Arial,sans-serif;font-size:28px;font-weight:800;color:#2C2A28;letter-spacing:-0.5px;">Headless CMS</span>
      </div>

      <!-- Hero band -->
      <div class="hero-band">
        <p>&#x2728; &nbsp;your application is with us&nbsp; &#x2728;</p>
      </div>

      <!-- Body -->
      <div class="body-content">
        <p class="greeting">hi {{full_name}}! &#x1F64C;</p>
        <p class="body-text">
          you're officially in our inbox — and we're genuinely excited you want to collaborate with Headless CMS. we've received your KOL application and our team is already taking a look.
        </p>

        <!-- Steps -->
        <div class="steps-box">
          <p class="steps-title">what happens next</p>
          <div class="step-item">
            <div class="step-dot"><span>1</span></div>
            <div class="step-text">our team reviews your profile &amp; niche fit</div>
          </div>
          <div class="step-item">
            <div class="step-dot"><span>2</span></div>
            <div class="step-text">if it's a match, we'll reach out within <strong>3–5 business days</strong></div>
          </div>
          <div class="step-item">
            <div class="step-dot"><span>3</span></div>
            <div class="step-text">then we get the fun part started &#x1F33F;</div>
          </div>
        </div>

        <!-- CTA -->
        <div class="cta-wrap">
          <a href="https://example.com" class="cta-btn">explore example.com</a>
        </div>
      </div>

      <hr class="divider" />

      <!-- Closing -->
      <div class="closing">
        <p>thank you for wanting to grow with us — we'll be in touch soon!</p>
        <p>
          warmly,<br/>
          <span class="sign-off">the Headless CMS team</span>
        </p>
      </div>

      <!-- Footer -->
      <div class="footer">
        <span style="font-family:'Manrope',Arial,sans-serif;font-size:16px;font-weight:800;color:#FFFFFF;letter-spacing:-0.3px;">Headless CMS</span>
        <div class="footer-links">
          <a href="https://example.com">example.com</a>
          <a href="mailto:hello@example.com">hello@example.com</a>
        </div>
        <div class="footer-copy">&copy; 2026 Headless CMS. all rights reserved.</div>
      </div>

    </div>
  </div>
</body>
</html>
HTML;

        foreach (Domain::all() as $domain) {
            EmailSetting::firstOrCreate(
                [
                    'domain_slug' => $domain->slug,
                    'type' => 'business_application',
                    'subject' => 'Headless CMS – B2B Enquiry Received',
                ],
                [
                    'body' => $b2bBody,
                    'cc' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ],
            );

            EmailSetting::firstOrCreate(
                [
                    'domain_slug' => $domain->slug,
                    'type' => 'kol_application',
                    'subject' => 'Headless CMS – KOL Application Received',
                ],
                [
                    'body' => $kolBody,
                    'cc' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ],
            );
        }
    }
}
