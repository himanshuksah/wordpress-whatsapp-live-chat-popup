<?php
/**
 * WordPress WhatsApp Live Chat Popup
 *
 * Description: Adds a floating WhatsApp support button with a lead capture popup.
 * Version: 1.0.0
 * Author: Technical Himanshu
 * Website: https://technicalhimanshu.in
 * License: MIT
 */

function add_whatsapp_live_chat_popup() {

$whatsapp_number = '911234567890'; // international format without + or spaces
?>

<style>

#whatsapp-popup{
position:fixed;
bottom:85px;
right:20px;
z-index:9999;
animation:whatsappPulse 2s infinite;
}

#whatsapp-popup img{
width:55px;
height:auto;
cursor:pointer;
}

@keyframes whatsappPulse{
0%{transform:scale(1);}
50%{transform:scale(1.1);}
100%{transform:scale(1);}
}

#lead-form-overlay{
display:none;
position:fixed;
bottom:70px;
right:20px;
width:300px;
background:#fff;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
z-index:10000;
}

#lead-form{
padding:15px;
position:relative;
}

#lead-form p{
font-weight:600;
margin-bottom:10px;
font-size:15px;
}

#lead-form input,
#lead-form textarea{
width:100%;
padding:8px;
margin-bottom:8px;
border-radius:6px;
border:1px solid #ddd;
box-sizing:border-box;
font-size:14px;
}

#lead-form textarea{
resize:vertical;
height:70px;
}

#submit-form{
background:#25D366;
color:#fff;
border:none;
padding:9px;
font-size:14px;
border-radius:6px;
cursor:pointer;
width:100%;
font-weight:600;
}

#submit-form:hover{
background:#1ebe5d;
}

#close-lead-form{
position:absolute;
top:8px;
right:10px;
font-size:18px;
cursor:pointer;
}

.error-message{
color:red;
font-size:12px;
}

.support-note{
font-size:11px;
color:#777;
margin-top:4px;
}

/* Tablet */

@media(max-width:768px){

#whatsapp-popup{
bottom:95px;
right:15px;
}

#whatsapp-popup img{
width:65px; /* increased mobile icon */
}

#lead-form-overlay{
width:90%;
right:5%;
bottom:90px;
}

}

/* Small phones */

@media(max-width:480px){

#lead-form-overlay{
width:94%;
right:3%;
left:3%;
bottom:85px;
}

}

</style>


<div id="whatsapp-popup">

<img loading="lazy"
src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg"
alt="WhatsApp Support">

</div>


<div id="lead-form-overlay">

<div id="lead-form">

<div id="close-lead-form">&times;</div>

<p>WhatsApp Support</p>

<form id="lead-form-submit">

<input type="text" id="name" placeholder="Your Name" required>

<input type="email" id="email" placeholder="Your Email" required>

<input type="text" id="order_id" placeholder="Order ID (Optional)">

<textarea id="message" placeholder="Your Message" required></textarea>

<input type="hidden" id="url" value="<?php echo esc_url(get_permalink()); ?>">

<button type="button" id="submit-form">Start WhatsApp Chat</button>

<div class="error-message" id="error-message"></div>

<div class="support-note">
We will only use this information to respond to your support request.
</div>

</form>

</div>

</div>


<script>

jQuery(document).ready(function($){

$("#whatsapp-popup img").click(function(){
$("#lead-form-overlay").show();
});

$("#close-lead-form").click(function(){
$("#lead-form-overlay").hide();
});

$(document).mouseup(function(e){

var container=$("#lead-form");

if(!container.is(e.target) && container.has(e.target).length===0){
$("#lead-form-overlay").hide();
}

});

$("#submit-form").click(function(){

var name=$("#name").val();
var email=$("#email").val();
var order_id=$("#order_id").val();
var message=$("#message").val();
var url=$("#url").val();

var whatsapp_number="<?php echo esc_js($whatsapp_number); ?>";

if(name && email && message){

var whatsappMessage="Hello 👋%0A%0A";

whatsappMessage+="Name: "+name+"%0A";
whatsappMessage+="Email: "+email+"%0A";

if(order_id){
whatsappMessage+="Order ID: "+order_id+"%0A";
}

whatsappMessage+="%0AMessage:%0A"+message+"%0A%0A";

whatsappMessage+="Page URL:%0A"+url;

var whatsappLink="https://wa.me/"+whatsapp_number+"?text="+whatsappMessage;

window.open(whatsappLink,"_blank");

$("#lead-form-overlay").hide();

}else{

$("#error-message").text("Please fill all required fields.");

}

});

});

</script>

<?php
}

add_action('wp_footer','add_whatsapp_live_chat_popup');