<br>
Hi <?php echo $user; ?>,
<br>
Your, ticket has been raised successfully. One of our representative will connect to you soon on the same. 
<br>
Here are the details for your ticket :
<br>
<table>
	<tr>
		<td>Ticket Id</td>
		<td>Ticket Issue</td>
	</tr>
	<tr>
		<td>#<?= $ticket->id?></td>
		<td><?= $ticket->title?></td>
	</tr>
</table>
<br>