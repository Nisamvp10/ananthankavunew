<?php $title='Contact Us'; $malayalamTitle='ക്ഷേത്രവുമായി ബന്ധപ്പെടാൻ'; include 'header.php'; ?>
<section class="columns">
<div>
<div class="eyebrow">24-hour helpline</div>
<h2>Contact the Temple</h2>
<p>Ananthankavu Naga Lakshmi Temple<br>Vazhoor P.O., Kodungoor, Kottayam<br>Kerala 686504</p>
<p>We welcome enquiries in Malayalam, English, Hindi, Tamil and Kannada.</p>
<a class="gold" href="tel:+919847245103">+91 98472 45103</a>
<a class="outline" href="https://wa.me/919847245103"><img width="22" src="<?=$root?>images/whatsapp.png" alt=""> WhatsApp</a>
<p><a href="mailto:drdileepkumarkp@gmail.com">drdileepkumarkp@gmail.com</a></p>
<p>For a free horoscope consultation, include your date, time and place of birth. The temple can advise on offerings based on your Kundali (Graha Sthithi).</p>
<a class="outline" href="https://www.google.com/maps/search/?api=1&amp;query=Ananthankavu+Nagalakshmi+Temple+Kodungoor">Get directions ↗</a>
<img class="contact-symbol" src="<?=$root?>images/ombg1.png" alt="Om">
</div>
<form class="panel" action="<?=$root?>ananthankavu/send_mail" method="post">
<?php include 'notice.php'; ?>
<h3>Enquiry Form</h3>
<label>Name<input name="name" autocomplete="name"></label>
<label>Email<input type="email" name="email" autocomplete="email"></label>
<label>Phone<input type="tel" name="phone" autocomplete="tel"></label>
<label>Message<textarea name="message" rows="5"></textarea></label>
<button class="gold" type="submit" name="send" value="Submit">Send enquiry →</button>
</form>
</section>
<?php include 'footer.php'; ?>
