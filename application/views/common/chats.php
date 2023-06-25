<?php
//$user = $this->uri->segment(3);
if (isset($_SESSION['youid'])) {
  $youid = $_SESSION['youid'];
} else {
  $youid = '';
}
//$you = $user;
//$youDetail = $this->mm->getUserDetails($you);
$me = $this->session->userdata("userid");
$myDetail = $this->mm->getUserDetails($me);
?>
<style>
  div.ex3 {
    height: 530px;
    overflow: auto;
  }

  div.chat-form {
    border: 6px solid;
  }

  div.gh {
    /* background-image: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQM2204DoUClpXxkAmou89H3q3UcxjTegJCtQ&usqp=CAU") !important; */
    background-color: #DCF8C6 !important;
    height: 530px;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    position: relative;
    overflow: auto;
  }

  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }

  div.adminBox {
    color: #fff !important;
    background-color: #075E54;
    /* border: 1px solid #5e261a !important; */
    border-radius: 15px 0px 15px 15px !important;
    margin-left: 300px;
  }

  div.userBox {
    color: #000 !important;
    background-color: #ffffff;
    border-radius: 0px 15px 15px 15px !important;
    margin-right: 300px;
  }

  p.msg-para {
    text-align: justify;
    text-justify: inter-word;
    padding: 10px 10px 10px 10px;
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

  /* 
	div.card {
		border: 1px #eee !important;
	} */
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
    <style>
      .my-name {
        float: left;
        color: #000;
        font-weight: bold;
      }
    </style>

    <div class="row">
      <div class="col-lg-4 col-xl-4 col-sm-12">
        <div class="card ex3" id="chating-user">
          <div class="card-header ch-mn">
            <div class="my-name">
              <?php echo $myDetail->name; ?>
            </div>
            <div style="float:right;color:#a10f05" class="mycontent-left">
              <a id="newchat" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="New Chat"><i class="align-middle" data-feather="plus"></i></a>
            </div>
          </div>
          <div class="crad-body userlistinchat">

          </div>
        </div>
        <div class="card ex3" id="all-user" style="display: none;">
          <div class="card-header ch-mn">
            <div class="my-name">
              New Chat
            </div>
            <div style="float:right;color:#a10f05" class="mycontent-left">
              <a id="goback" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Go Back"><i class="align-middle" data-feather="arrow-left"></i></a>
            </div>
          </div>
          <div class="crad-body">
            <?php
            $alluser = $this->mm->getAllData7(['status' => 1, 'get_msg' => 1, 'id !=' => $me], 'users');
            foreach ($alluser as $userd) {
            ?>
              <div class="list-group" style="font-weight:bold;color:#fff!important">
                <a onclick="setChatId('<?php echo $userd->id; ?>')" href="javascript:void()" class="list-group-item" style="background-color:<?php echo $you == $userd->id ? '#ffff66' : ''; ?>;">
                  <div class="row no-gutters align-items-center">
                    <div class="col-12">
                      <div class="text-dark"><?php echo ucwords($userd->name); ?> (<?php echo ucwords($userd->role); ?>)
                      </div>
                      <div class="text-dark"></div>
                    </div>
                  </div>
                </a>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
      <div class="col-lg-8 col-xl-8 col-sm-12">
        <?php //if ($you != '') { 
        ?>
        <div class="card gh" id="chatDiv">
          <div class="card-header">
            <div class="my-name my-name-you">
              <?php echo $youDetail->name; ?> (<?php echo $youDetail->role; ?>)
            </div>

            <span style="float:right;"><a href="<?php echo base_url('c/lock') ?>" class="btn btn-sm btn-danger">Lock</a></span>
            <span style="float:right;"><a onclick="clearAll()" href="javascript:void()" class="btn btn-sm btn-danger">Clear</a></span>
          </div>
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
          <center style="display:none;" id="loadingpart"><span>Loading...</span></center>
          <div class="card-body ex3 chatDiv" id="jkl">

          </div>
        </div>
        <?php //} else { 
        ?>
        <div class="card gh" id="chatDivBlank" style="display: none;">
          <div class="card-body">
            <div class="media">
              <div class="media-body">
                <center>
                  <img src="https://tutelaage.b-cdn.net/wp-content/uploads/2021/09/tutelage-study-logo-1.png" alt="Tutelage Study Chat Box">
                </center>
              </div>
            </div>
          </div>
        </div>
        <?php //} 
        ?>
        <input type="hidden" value="<?php echo $youid; ?>" id="youid">
      </div>
    </div>
  </div>
</main>
<script>
  function clearAll() {
    var sender = '<?php echo $me; ?>';
    var receiver = $('#youid').val();
    //alert(sender + ' , ' + receiver);
    $.ajax({
      url: "<?php echo base_url('Common/clearAllChat'); ?>",
      method: "POST",
      data: {
        sender: sender,
        receiver: receiver,
      },
      success: function(data) {
        fetchUserLIstinChat();
        fetchChat();
      }
    });
  }

  function setChatId(you) {
    var you = you;
    if (you == '') {
      $('#chatDivBlank').show();
      $('#chatDiv').hide();
    } else {
      $('#chatDivBlank').hide();
      $('#chatDiv').show();
    }
    $('#loadingpart').show();
    $('#youid').val(you);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/fetchChatDetail",
      method: "POST",
      data: {
        you: you
      },
      success: function(data) {
        $('.my-name-you').text(data);
        fetchChat();
      }
    });
  }
  $(document).ready(function() {
    var you = $('#youid').val();
    if (you == '') {
      $('#chatDivBlank').show();
      $('#chatDiv').hide();
    } else {
      $('#chatDivBlank').hide();
      $('#chatDiv').show();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchChatDetail",
        method: "POST",
        data: {
          you: you
        },
        success: function(data) {
          $('.my-name-you').text(data);
          fetchChat();
        }
      });
    }
  });
  //const jkl = document.getElementById('jkl');
  //var you = $('#youid').val();


  fetchUserLIstinChat();

  function fetchUserLIstinChat() {
    var sender = '<?php echo $me; ?>';
    //alert(sender + ' , ' + receiver);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/fetchUserLIstinChat",
      method: "POST",
      data: {
        me: sender
      },
      success: function(data) {
        $('.userlistinchat').html(data);
        //msgSeen();
        //fetchChat();
        //scrollToBottom();
      }
    });
  }
  fetchChat();

  function fetchChat() {
    // var receiver = '<?php echo $you; ?>';
    var receiver = $('#youid').val();
    var sender = '<?php echo $me; ?>';
    //alert(sender + ' , ' + receiver);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/fetchChat",
      method: "POST",
      data: {
        sender: sender,
        receiver: receiver
      },
      success: function(data) {
        $('.chatDiv').html(data);
        $('#loadingpart').hide();
        fetchChat();
        fetchUserLIstinChat();
        msgSeen();
        //scrollToBottom();
      }
    });
  }

  // function scrollToBottom() {
  // 	jkl.scrollTop = jkl.scrollHeight;
  // }
  // scrollToBottom();

  function msgSeen() {
    var otherguy = $('#youid').val();;
    var me = '<?php echo $me; ?>';
    //alert(sender+' , '+receiver);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/msgSeen",
      method: "POST",
      data: {
        me: me,
        otherguy: otherguy
      },
      success: function(data) {

      }
    });
  }
  $("#message").keypress(function(e) {
    if (e.which === 13) {
      //scrollToBottom();
      //const jkl	 = document.getElementById('jkl');
      var message = $('#message').val();
      var receiver = $('#youid').val();
      var sender = '<?php echo $me; ?>';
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
            // const jkl	 = document.getElementById('jkl');
            // jkl	.scrollTop = jkl	.scrollHeight;
          }
        });
      }
    }
  });
  $(document).ready(function() {
    $('#sendmsg').on('click', function() {
      var message = $('#message').val();
      var receiver = $('#youid').val();;
      var sender = '<?php echo $me; ?>';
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
            scrollToBottom();
          }
        });
      }
    });
  });
  $(document).ready(function() {
    $('#goback').on('click', function() {
      $('#chating-user').show();
      $('#all-user').hide();
    });
    $('#newchat').on('click', function() {
      $('#chating-user').hide();
      $('#all-user').show();
    });
  });
</script>