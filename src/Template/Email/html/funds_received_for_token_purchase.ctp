<?php if(isset($status) && $status == "Failed") { ?>

<br>
Hi <?=ucfirst($transaction->user->name)?>
<br>
<p>Your order has not been successfull due to payment failure. <?= $message ?></p>
<br>
In case of any issue please raise an ticket on the support section and one of our representative will connect to you soon.
<br>

<?php } elseif(isset($status) && $status == "order_placed") { ?>
	<br>
	Hi <?=ucfirst($name)?>
	<br>
	<p>Thank you for placing the request for buy tokens on Aussie Digital website.Once you transfer payments you will see the number of purchased tokens added to the purchased tokens.</p>
	<br>
	In case of any issue please raise an ticket on the support section and one of our representative will connect to you soon.
	<br>

<?php } elseif(isset($status) && $status == "pending") { ?>

	<br>
	Hi <?=ucfirst($name)?>
	<br>
	<p>Just to bring in notice that payment is pending with Aussie Digital website for your last order. Plase login and make paymeny via stript to get tokens. </p>
	<br>
	<p>We use a third party payment processor stripe.com for all USD transactions. No Credit or Debit card details are taken or kept by the Aussie Digital Website. All the processing is done by Stripe. Please visit their website for more details if you have any concerns. https://stripe.com/. </p>
	<br>
	In case of any issue please raise an ticket on the support section and one of our representative will connect to you soon.
	<br>

<?php } elseif(isset($status) && $status == "admin funds received") { ?>

	<br>
	Hi Admin,
	<br>
	<p>We have received the funds for the Transaction ID `<?=$transaction->txn_id?>`. </p>

<?php } else { ?>

<br>
Hi <?=ucfirst($transaction->user->name)?>
<br>
<p>We have received the funds for the Transaction ID `<?=$transaction->txn_id?>`. your tokens will be shown in the "Purchased Tokens" section located in the top right corner of your dashboard in a few moments.</p>
<br>
In case of any issue please raise an ticket on the support section and one of our representative will connect to you soon.
<br>
<?php } ?>
