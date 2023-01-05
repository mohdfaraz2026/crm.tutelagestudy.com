<?php
$user = $this->uri->segment(3);
?>
<style>
	div.ex3 {
		height: 555px;
		overflow: auto;
	}

	div.chat-form {
		border: 6px solid;
	}

	div.gh {
		height: 555px;
		overflow: auto;
	}

	div.card {
		background-color: #fff;
		border: 1px solid orange;
	}

	div.adminBox {
		color: #fff !important;
		background-color: #25D366;
		border-radius: 20px 0px 20px 20px !important;
	}

	div.userBox {
		color: #000 !important;
		background-color: #ffffff;
		border-radius: 0px 20px 20px 20px !important;
	}

	/* div.adminBox:hover {
		color:#000!important;
	  font-weight: bold!important;
	  border: 1px solid #99ff66!important;
	  border-radius: 30px 0px 30px 30px!important;
	} */

	img.adminImg {
		border: 1px solid #80ffaa !important;
	}

	div.signBox {
		border: 1px solid #cc3300 !important;
	}

	/* width */
	::-webkit-scrollbar {
		width: 7px;
	}

	/* Track */
	::-webkit-scrollbar-track {
		background: #f1f1f1;
	}

	/* Handle */
	::-webkit-scrollbar-thumb {
		background: #888;
	}

	/* Handle on hover */
	::-webkit-scrollbar-thumb:hover {
		background: #555;
	}

	/*.box {
	  width: 300px;
	  margin: 50px auto;
	  background: #00bfb6;
	  padding: 20px;
	  text-align: center;
	  font-weight: 900;
	  color: #fff;
	  font-family: arial;
	  position:relative;
	}*/
	/*.sb1:before {
	  content: "";
	  width: 0px;
	  height: 0px;
	  position: absolute;
	  border-left: 10px solid #fff;
	  border-right: 10px solid transparent;
	  border-top: 10px solid #fff;
	  border-bottom: 10px solid transparent;
	  right: -20px;
	  top: 6px;
	}
	.sb2:before {
	  content: "";
	  width: 0px;
	  height: 0px;
	  position: absolute;
	  border-left: 10px solid transparent;
	  border-right: 10px solid #fff;
	  border-top: 10px solid #fff;
	  border-bottom: 10px solid transparent;
	  left: -19px;
	  top: 6px;
	}*/
</style>
<main class="content" onload="showButton()">
	<div class="container-fluid p-0">
		<?php if ($this->session->flashdata('smsg')) { ?>
			<div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
				<div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
				<div class="alert-message"><strong><?php echo $this->session->flashdata('smsg'); ?></strong></div>
				<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
		<?php } ?>
		<div class="row">
			<div class="col-lg-4 col-xl-4 col-sm-12 order-3 order-lg-1">
				<div class="card ex3">
					<div class="list-group" style="font-weight:bold;color:#fff!important">
						<a href="<?php echo base_url('Employe/chats/admin'); ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == 'admin' ? '#ffff66' : ''; ?>;">
							<div class="row no-gutters align-items-center">
								<div class="col-12">
									<div class="text-dark">Admin</div>
									<div class="text-dark"></div>
								</div>
							</div>
						</a>
					</div>
					<?php
					$alexl = $this->mm->getAllData('tbl_admin');
					foreach ($alexl as $alexl) {
						if ($this->session->userdata('loginid') != $alexl->loginid) {
					?>
							<div class="list-group" style="font-weight:bold;color:#fff!important">
								<a href="<?php echo base_url('Employe/chats/' . $alexl->loginid); ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == $alexl->loginid ? '#ffff66' : ''; ?>;">
									<div class="row no-gutters align-items-center">
										<div class="col-12">
											<div class="text-dark"><?php echo ucwords($alexl->name); ?> (<?php echo ucwords($alexl->loginid); ?>)</div>
											<div class="text-dark"></div>
										</div>
									</div>
								</a>
							</div>
					<?php }
					} ?>
				</div>
			</div>
			<div class="col-lg-8 col-xl-8 col-sm-12 order-3 order-lg-1">
				<div class="card gh" id="chatDiv">
					<div class="card-body">
						<div class="tile-footer">
							<div class="chat-form">
								<div class="input-group">
									<input type="text" class="form-control" placeholder="Type your message here..." id="message">
									<span class="input-group-btn">
										<button class="btn btn-default" type="button" id="sendmsg"><i style="color:#1a962c" class="fa fa-chevron-right"></i></button>
									</span>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body ex3 chatDiv" id="jkl" style="background-color:#d8fac5">
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<script>
	const jkl = document.getElementById('jkl');
	fetchChat();

	function fetchChat() {
		var receiver = '<?php echo $user; ?>';
		var sender = '<?php echo $this->session->userdata('loginid'); ?>';
		//alert(sender+' , '+receiver);
		$.ajax({
			url: "<?php echo base_url(); ?>Common/fetchChat",
			method: "POST",
			data: {
				sender: sender,
				receiver: receiver
			},
			success: function(data) {
				$('.chatDiv').html(data);
				fetchChat();
				//scrollToBottom();
			}
		});
	}

	function scrollToBottom() {
		jkl.scrollTop = jkl.scrollHeight;
	}
	scrollToBottom();
	$("#message").keypress(function(e) {
		if (e.which === 13) {
			var message = $('#message').val();
			var receiver = '<?php echo $this->uri->segment(3); ?>';
			var sender = '<?php echo $this->session->userdata('loginid'); ?>';
			//alert(sender+' , '+message+' , '+receiver);
			if (message != '') {
				$.ajax({
					url: "<?php echo base_url(); ?>Common/addMessage",
					method: "POST",
					data: {
						sender: sender,
						receiver: receiver,
						message: message
					},
					success: function(data) {
						$('#message').val('');
					}
				});
			}
		}
	});

	$(document).ready(function() {
		$('#sendmsg').on('click', function() {
			var message = $('#message').val();
			var receiver = '<?php echo $user; ?>';
			var sender = '<?php echo $this->session->userdata('loginid'); ?>';
			//alert(sender+' , '+message+' , '+receiver);
			if (message != '') {
				$.ajax({
					url: "<?php echo base_url(); ?>Common/addMessage",
					method: "POST",
					data: {
						sender: sender,
						receiver: receiver,
						message: message
					},
					success: function(data) {
						$('#message').val('');
					}
				});
			}
		});
	});
</script>
<script>
	// Replace the <textarea> with a CKEditor
	CKEDITOR.replace('p');
</script>