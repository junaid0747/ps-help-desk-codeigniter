<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Parts Specialists is at community service">
  <meta name="author" content="Parts Specialists">
  <meta name="keywords" content="Parts Specialists, community service, complaints">
  <title>Parts Specialists Dash | Incident Details</title>
  <!--HEADER START-->
  <?php include_once('inc/styles.php') ?>
  <!--HEADER END-->
</head>

<body>
  <!-- Pre Loader Script -->
  <script src="<?php echo base_url('assets/admin/js/preloader.js'); ?>"></script>
  <!-- Pre Loader Script -->
  <div class="body-wrapper">
    <!--SIDEBAR START-->
    <?php include_once('inc/menu.php') ?>
    <!--SIDEBAR END-->
    <!-- partial -->
    <div class="main-wrapper mdc-drawer-app-content">
      <!--TOP HEADER START-->
      <?php include_once('inc/header.php') ?>
      <!--TOP HEADER END-->
      <div class="page-wrapper mdc-toolbar-fixed-adjust">
        <main class="content-wrapper">
          <div class="mdc-layout-grid">
            <div class="mdc-layout-grid__inner">

              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                <div class="mdc-card">
                  <h6>Claim Status:
                    <span class="mdc-typography mdc-theme--info claim-status" style="font-size:12px;">
                      <?php
                      if ($claim_details['status'] == 'progress') {
                        echo 'In Progress';
                      } else {
                        echo ucfirst(str_replace("_", " ", $claim_details['status']));
                      }
                      ?>
                    </span>
                  </h6>
                  <h6>Closed Date:
                    <span class="mdc-typography mdc-theme--success claim-close-date" style="font-size:12px;">
                      <?php echo $claim_details['closing']; ?>
                      <span>
                  </h6>
                  <div class="menu-button-container">
                    <div style="display: none;">
                      <?php if ($claim_details['status'] == 'pending') { ?>
                        <button class="mdc-button mdc-menu-button mdc-button--raised mdc-ripple-upgraded" style="--mdc-ripple-fg-size:95px; --mdc-ripple-fg-scale:1.83145; --mdc-ripple-fg-translate-start:1.05005px, -29.9px; --mdc-ripple-fg-translate-end:32.4938px, -29.5px;margin-top:15px;" id="markProgress" data-id="<?php echo $claim_details['id']; ?>">
                          Mark as in progress
                        </button>
                      <?php } ?>
                      <?php if ($claim_details['status'] == 'progress' || $claim_details['status'] == 'pending') { ?>
                        <button class="mdc-button mdc-menu-button mdc-button--raised filled-button--dark mdc-ripple-upgraded" style="--mdc-ripple-fg-size:95px; --mdc-ripple-fg-scale:1.83145; --mdc-ripple-fg-translate-start:1.05005px, -29.9px; --mdc-ripple-fg-translate-end:32.4938px, -29.5px;margin-top:15px;" id="markClose" data-id="<?php echo $claim_details['id']; ?>">
                          Close Claim
                        </button>
                      <?php } ?>
                    </div>
                    <?php
                    $claim_id = $claim_details['id'];
                    $status = $claim_details['status'];
                    ?>
                    <!-- Add a wrapper div with data-status for easier JS handling -->
                    <div id="claimStatusForm" style="width: 100%; margin-top:25px;">
                      <p>Update Incident Status:</p>
                      <select class="mdc-select mdc-menu-button" id="claimStatus" style="border-radius: 4px;width: 260px;height:38px;">
                        <!-- <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option> -->
                        <option value="open" <?= $status == 'open' ? 'selected' : '' ?>>Open</option>
                        <option value="in progress" <?= $status == 'in progress' ? 'selected' : '' ?>>In Progress</option>
                        <!-- 
                              <option value="accepted" <?= $status == 'accepted' ? 'selected' : '' ?>>Mark as Accepted</option>
                              <option value="out_of_guarantee" <?= $status == 'out_of_guarantee' ? 'selected' : '' ?>>Out of Guarantee</option> -->
                        <option value="finished" <?= $status == 'finished' ? 'selected' : '' ?>>Finished</option>
                        <option value="closed" <?= $status == 'closed' ? 'selected' : '' ?>>Close Claim</option>
                      </select>

                      <!-- Save Status -->
                      <button class="mdc-button mdc-menu-button mdc-button--raised mdc-ripple-upgraded updateStatus" data-id="<?= $claim_id; ?>">
                        Save Status
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Claim Information -->
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                <div class="mdc-card p-0">
                  <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th class="text-left">Incident Data</th>
                          <th class="text-left"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="text-left border-right">End-user Name</td>
                          <td class="text-left"><?php echo $claim_details['name'] ?? 'N/A' ?></td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">End-user Number</td>
                          <td class="text-left">
                            <?php echo $claim_details['number'] ?>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">Incident Number</td>
                          <td class="text-left">
                            <?php echo $claim_details['incident_number'] ?>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">Question</td>
                          <td class="text-left">
                            <?php echo $claim_details['question'] ?>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">Subject</td>
                          <td class="text-left">
                            <?php echo $claim_details['subject'] ?>
                          </td>
                        </tr>
                        <!-- <tr>
                              <td class="text-left border-right">Company</td>
                              <td class="text-left"><?php // echo $claim_details['company']
                                                    ?></td>
                            </tr> -->
                        <tr>
                          <td class="text-left border-right">Product Number</td>
                          <td class="text-left"><?php echo $claim_details['item_no'] ?></td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">Quantity</td>
                          <td class="text-left"><?php echo $claim_details['quantity'] ?></td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">Incident Received Date</td>
                          <td class="text-left"><?php echo $claim_details['added'] ?></td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">Chassis Number</td>
                          <td class="text-left"><?php echo $claim_details['chassis'] ?></td>
                        </tr>
                        <tr>
                          <td class="text-left border-right">Application Model</td>
                          <td class="text-left"><?php echo $claim_details['app_model'] ?></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>


              <!-- Claim Details Section -->

              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                <div class="mdc-card p-0">
                  <div class="card-h">
                    <h6 class="card-title text-left" style="margin-bottom:0;">Details</h6>
                  </div>
                  <div class="card-block text-left">
                    <p><?php echo $claim_details['details'] ?></p>
                  </div>
                </div>
              </div>

              <!-- Claims Photo Section -->
              <?php if (!empty($claim_details['images'])) { ?>
                <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                  <div class="mdc-card p-0">
                    <div class="card-h">
                      <h6 class="card-title text-left" style="margin-bottom:0;">Images</h6>
                    </div>
                    <div class="card-block text-left images">

                      <?php foreach ($claim_details['images'] as $file): ?>
                        <?php
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        ?>

                        <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                          <!-- Image preview -->
                          <img class="claim-photo" src="<?php echo $file; ?>" alt="Attachment">


                        <?php endif; ?>

                      <?php endforeach; ?>

                    </div>
                  </div>
                </div>
              <?php } ?>

            <?php 
if (!empty($claim_details['images'])) { 
    // Filter only video files
    $videoFiles = array_filter($claim_details['images'], function($file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $videoFormats = ['mp4', 'webm', 'ogg', 'mov', 'mkv', 'avi', 'wmv', 'flv', 'm4v', '3gp'];
        return in_array($ext, $videoFormats);
    });
    
    // Check if there are any video files after filtering
    if (!empty($videoFiles)) { 
?>
                <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                  <div class="mdc-card p-0">
                    <div class="card-h">
                      <h6 class="card-title text-left" style="margin-bottom:0;">Videos</h6>
                    </div>
                    <div class="card-block text-left images">

                      <!-- Include Video.js -->
                      <link href="https://vjs.zencdn.net/7.20.3/video-js.css" rel="stylesheet" />
                      <script src="https://vjs.zencdn.net/7.20.3/video.min.js"></script>
                      <!-- Include Font Awesome for icons -->
                      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

                      <div class="videos-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 20px; margin-top: 15px;">
                        <?php foreach ($videoFiles as $index => $file): ?>
                          <?php
                          $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                          $videoId = 'videoPlayer' . $index;
                          $fileName = basename($file);

                          // Browser support matrix
                          $browserSupported = ['mp4', 'webm', 'ogg'];
                          $mayWork = ['mov', 'mkv']; // Some browsers might play these
                          $unlikelyToWork = ['avi', 'wmv', 'flv']; // Rarely supported
                          ?>

                          <div class="video-item" style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; background: #fafafa; height: fit-content;">

                            <!-- Format Badge -->
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                              <span class="format-badge" style="background: <?php echo in_array($ext, $browserSupported) ? '#28a745' : (in_array($ext, $mayWork) ? '#ffc107' : '#dc3545'); ?>; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold;">
                                <?php echo strtoupper($ext); ?>
                              </span>
                              <small style="color: #666; font-size: 11px;"><?php echo $fileName; ?></small>
                            </div>

                            <?php if (in_array($ext, $browserSupported)): ?>
                              <!-- Direct playback for well-supported formats -->
                              <video
                                id="<?php echo $videoId; ?>"
                                class="video-js w-100"
                                controls
                                preload="auto"
                                width="100%"
                                height="200"
                                data-setup='{}'>
                                <source src="<?php echo $file; ?>" type="video/<?php echo $ext; ?>">
                                <p class="vjs-no-js" style="text-align: center; padding: 20px;">
                                  Your browser doesn't support HTML5 video.<br>
                                  <a href="<?php echo $file; ?>" download class="btn btn-sm btn-primary mt-2">
                                    <i class="fas fa-download"></i> Download Video
                                  </a>
                                </p>
                              </video>

                            <?php elseif (in_array($ext, $mayWork)): ?>
                              <!-- Try playback with multiple MIME types -->
                              <div class="video-with-fallback">
                                <video
                                  id="<?php echo $videoId; ?>"
                                  class="video-js w-100"
                                  controls
                                  preload="metadata"
                                  width="100%"
                                  height="200"
                                  data-setup='{}'
                                  onerror="showDownloadFallback('<?php echo $index; ?>', '<?php echo $file; ?>', '<?php echo $ext; ?>')">
                                  <!-- Try multiple source types -->
                                  <source src="<?php echo $file; ?>" type="video/quicktime">
                                  <source src="<?php echo $file; ?>" type="video/mp4">
                                  <source src="<?php echo $file; ?>" type="video/x-matroska">
                                  <source src="<?php echo $file; ?>" type="video/x-msvideo">
                                  <p class="vjs-no-js" style="text-align: center; padding: 20px;">
                                    <strong>Format: <?php echo strtoupper($ext); ?></strong><br>
                                    This format may not play in your browser.
                                  </p>
                                </video>

                                <!-- Download button for mayWork formats -->
                                <div style="text-align: center; margin-top: 10px;">
                                  <a href="<?php echo $file; ?>" download class="btn btn-warning btn-sm">
                                    <i class="fas fa-download"></i> Download <?php echo strtoupper($ext); ?> File
                                  </a>
                                </div>

                                <!-- Fallback message (hidden by default) -->
                                <div id="fallback-<?php echo $index; ?>" class="fallback-message" style="display: none; text-align: center; margin-top: 10px;">
                                  <div class="alert alert-danger" style="padding: 10px; font-size: 12px;">
                                    <strong>Playback failed!</strong><br>
                                    <a href="<?php echo $file; ?>" download class="btn btn-primary btn-sm mt-1">
                                      <i class="fas fa-download"></i> Download Instead
                                    </a>
                                  </div>
                                </div>
                              </div>

                            <?php elseif (in_array($ext, $unlikelyToWork)): ?>
                              <!-- Formats that rarely work - Download only -->
                              <div class="download-only" style="text-align: center; padding: 20px 0;">
                                <div style="font-size: 48px; color: #dc3545; margin-bottom: 10px;">
                                  <i class="fas fa-file-video"></i>
                                </div>
                                <h6 style="color: #dc3545; margin-bottom: 5px;">Format Not Supported</h6>
                                <p style="color: #666; font-size: 12px; margin-bottom: 15px;">
                                  <?php echo strtoupper($ext); ?> format cannot be played in browsers
                                </p>
                                <a href="<?php echo $file; ?>" download class="btn btn-danger">
                                  <i class="fas fa-download"></i> Download Video
                                </a>
                              </div>
                            <?php endif; ?>

                          </div>

                        <?php endforeach; ?>
                      </div>

                    </div>
                  </div>
                </div>

                <!-- Conversion Info Modal -->
                
<?php 
    } else {
        // Optional: Show message if no videos found
        echo '<div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                <div class="mdc-card p-0">
                    <div class="card-h">
                        <h6 class="card-title text-left" style="margin-bottom:0;">Videos</h6>
                    </div>
                    <div class="card-block text-left">
                        <p class="text-muted">No video files found.</p>
                    </div>
                </div>
              </div>';
    }
} 
?>


              <?php if (!empty($claim_details['images'])) { ?>
                <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                  <div class="mdc-card p-0">
                    <div class="card-h">
                      <h6 class="card-title text-left" style="margin-bottom:0;">Attachments</h6>
                    </div>
                    <div class="card-block text-left images">

                      <?php foreach ($claim_details['images'] as $file): ?>
                        <?php
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        ?>

                        <?php if (in_array($ext, ['doc', 'docx', 'pdf', 'csv', 'xlsx', 'txt'])): ?>
                          <a href="<?php echo $file; ?>" target="_blank" class="file-link">
                            📄 <?php echo basename($file); ?>
                          </a><br>



                        <?php endif; ?>

                      <?php endforeach; ?>

                    </div>
                  </div>
                </div>
              <?php } ?>


            </div>
          </div>
        </main>

        <!--CHAT START-->
        <div class="chat d-none" id="claimChat">

          <div class="chat-texts" id="chatContainer">
            <?php if (!empty($chat_list)) { ?>
              <?php foreach ($chat_list as $chat_date) { ?>
                <div class="chat-date text-center">
                  <h6><?= $chat_date['date']; ?></h6>
                </div>
                <?php foreach ($chat_date['chat_data'] as $chat) { ?>
                  <div class="text <?= ($chat['admin_sent'] == '1') ? 'sent' : ''; ?>">
                    <div class="text-content">
                      <p><?= $chat['message_text']; ?></p><span class="timestamp"><?= $chat['time']; ?></span>
                    </div>
                  </div>
                <?php } ?>
              <?php } ?>
            <?php } else { ?>

              <p>There is no chat available...</p>
            <?php } ?>
          </div>

          <div class="send-message">
            <?php if (!in_array($claim_details['status'], ['closed', 'finished'])) { ?>

              <div class="message-text">
                <textarea class="textarea" placeholder="Send Message" id="messageBody" autocomplete="off"></textarea>
                <img src="<?= base_url('assets/admin/images/send-icon.jpg'); ?>" class="send-icon" id="sendMsgBtn" />
              </div>
            <?php } else { ?>
              <div class="closed">
                <p class="text-center text-danger">Claim has been closed.</p>
              </div>
            <?php } ?>
          </div>

        </div>
        <!--CHAT END --->


        <!-- Chat Button -->
        <button class="start-chat-btn mdc-button mdc-button--raised mdc-ripple-upgraded" id="startChat" data-claimid="<?= $claim_details['id']; ?>" data-message="<?= $is_new_message; ?>">
          <?php if ($is_new_message > 0) { ?><span class="new-message"></span><?php } ?>
          <img src="<?= base_url('assets/admin/images/chat_icon.png'); ?>" style="height: 26px; width: 26px;">
        </button>
        <button class="start-chat-btn mdc-button mdc-button--raised mdc-ripple-upgraded d-none" id="closeChat">
          <i class="mdi mdi-close text-white" style="font-size: 34px;"></i>
        </button>
        <!-- Chat Button -->

        <!--FOOTER START-->
        <?php include_once('inc/footer.php') ?>
        <!--FOOTER END-->
      </div>
    </div>
  </div>
  <!--FOOTER START-->
  <?php include_once('inc/scripts.php') ?>
  <!--FOOTER END-->
  <div id="image-viewer">
    <span class="close">&times;</span>
    <img class="modal-content" id="full-image">
  </div>
  <div class="alert alert-warning d-none" role="alert">
    <button type="button" class="close-alert">×</button>
    <p class='message'></p>
  </div>
  <div class="alert alert-success d-none" role="alert">
    <button type="button" class="close-alert">×</button>
    <p class='message'></p>
  </div>
  <div id="loader" class="lds-dual-ring hidden overlay"></div>

  <script type="text/javascript">
    $(".images img").click(function() {
      $("#full-image").attr("src", $(this).attr("src"));
      $('#image-viewer').show();

      //Closing Chat Window
      $("#claimChat").slideDown(500).addClass('d-none');
      $("#closeChat").addClass('d-none');
      $("#startChat").removeClass('d-none');
    });

    $("#image-viewer .close").click(function() {
      $('#image-viewer').hide();
    });

    $(document).on('click', '#sendMsgBtn', function() {
      let message = $('#messageBody').val();
      let claimID = $('#startChat').data('claimid');
      if (message == '' || claimID == '') {
        return false;
      } else {
        $('#messageBody').val('');
        $('.chat .chat-texts').scrollTop($('.chat .chat-texts')[0].scrollHeight);
        let url = ROOT_URL + "admin/claims/send_message_to_claim_client/";
        $.ajax({
          url: url,
          type: 'POST',
          data: {
            'id': claimID,
            'message': message
          },
          success: function(res) {
            let chatData = '';
            var result = res;
            if (result.response == 'success') {
              $("#chatContainer").html('');
              $.each(result.chat_list, function(k, v) {
                chatData += '<div class="chat-date text-center"><h6>' + v.date + '</h6></div>';
                if (v.chat_data.length != 0) {
                  $.each(v.chat_data, function(key, val) {
                    let isAdmin = (val.admin_sent == '1') ? 'sent' : '';
                    chatData += '<div class="text ' + isAdmin + '"><div class="text-content"><p>' + val.message_text + '</p><span class="timestamp">' + val.time + '</span></div></div>';
                  });
                }
              });
              $("#chatContainer").html(chatData);
            }
          },
          error: function(error) {
            console.log(error);
          }
        });
      }
    });
    let claimID = $("#startChat").data('claimid');
    setInterval(function() {
      checkClientNewMessage(claimID);
    }, 5000);

    $(document).on("click", "#startChat", function() {
      $(this).addClass('d-none');
      let claimID = $(this).data('claimid');
      $("#claimChat").removeClass('d-none');
      $("#closeChat").removeClass('d-none');
      //Checking Chat
      getChatHistoryData(claimID, '1');
      $("#startChat .new-message").hide();
      $('.chat .chat-texts').scrollTop($('.chat .chat-texts')[0].scrollHeight);
    });

    $(document).on("click", "#closeChat", function() {
      $("#claimChat").slideDown(500).addClass('d-none');
      $(this).addClass('d-none');
      $("#startChat").removeClass('d-none');
    });

    //Clsoe window chat box when clicked on profile icon
    $(document).on("click", "#iconProfile", function() {
      $("#claimChat").slideDown(500).addClass('d-none');
      $("#closeChat").addClass('d-none');
      $("#startChat").removeClass('d-none');
    });

    //Checking New Message and Update Chat History
    function getChatHistoryData(claimID, isScroll = '0') {
      let url = ROOT_URL + "admin/claims/get_chat_history_data/";
      $.ajax({
        url: url,
        type: 'POST',
        data: {
          'id': claimID
        },
        success: function(res) {
          let result = res;
          if (result.response == 'success') {
            $("#chatContainer").html('');
            let chatData = '';
            $.each(result.chat_list, function(k, v) {
              chatData += '<div class="chat-date text-center"><h6>' + v.date + '</h6></div>';

              if (v.chat_data.length != 0) {
                $.each(v.chat_data, function(key, val) {
                  let isAdmin = (val.admin_sent == '1') ? 'sent' : '';

                  // Convert UTC date + time to local time
                  let utcDateTime = v.date.split('/').reverse().join('-') + 'T' + val.time + 'Z'; // convert d/m/Y to Y-m-d
                  let localDate = new Date(utcDateTime);
                  let localTimeString = localDate.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                  });

                  chatData += '<div class="text ' + isAdmin + '"><div class="text-content"><p>' + val.message_text + '</p><span class="timestamp">' + localTimeString + '</span></div></div>';
                });
              }
            });

            $("#chatContainer").html(chatData);
          }
          if (isScroll == '1') {
            $('.chat .chat-texts').scrollTop($('.chat .chat-texts')[0].scrollHeight);
          }
          if (result.is_scroll == '1') {
            $('.chat .chat-texts').scrollTop($('.chat .chat-texts')[0].scrollHeight);
          }
        },
        error: function(error) {
          console.log(error);
        }
      });
    }

    function checkClientNewMessage(claimID) {
      if ($("#claimChat").hasClass('d-none')) {
        checkNewMessageForDot(claimID);
      } else {
        getChatHistoryData(claimID);
      }
    }

    //Checking New Message and Show Message Icon scrollForNewMessage
    function checkNewMessageForDot(claimID) {
      let url = ROOT_URL + "admin/claims/check_new_message/";
      $.ajax({
        url: url,
        type: 'POST',
        data: {
          'id': claimID
        },
        success: function(res) {
          let result = res;
          if (result.response == 'success') {
            let iconurl = ROOT_URL + "assets/admin/images/chat_icon.png";
            $("#startChat").html('<span class="new-message"></span><img src="' + iconurl + '" style="height: 26px; width: 26px;"></i>');
            //New Message Alert Notification
            if (result.message != '') {
              $("#chat-success").addClass('active');
              $("#chat-success p").html(result.message);
              setTimeout(function() {
                $("#chat-success").fadeOut('fast').removeClass('active');
                $("#chat-success p").html('');
              }, 5000);
            }
          }
        },
        error: function(error) {
          console.log(error);
        }
      });
    }

    //Updating Claim status
    $(document).on('click', '.updateStatus', function() {
      let _id = $(this).data('id');
      let status = $("#claimStatus").val();

      if (!confirm(`Are you sure you want to mark this claim as ${status.replace(/_/g, " ")}?`)) {
        return false;
      }
      $.ajax({
        url: ROOT_URL + "admin/claims/claimStatusUpdate/",
        type: 'POST',
        data: {
          'id': _id,
          'status': status
        },
        beforeSend: function() {
          $('#loader').removeClass('hidden');
        },
        success: function(res) {
          var result = res;
          if (result.response === 'success') {
            $('.alert.alert-success').removeClass('d-none').find('p.message').html('Claim status updated successfully.');

            // Update UI dynamically
            $("span.claim-status").html(status.replace('_', ' ').charAt(0).toUpperCase() + status.replace('_', ' ').slice(1));
            $("span.claim-close-date").html(result.date);

            // Update the claim's status in data attribute
            $('#claimContainer').attr('data-status', status);
          } else {
            let message = 'Server not responding right now.';
            if (result.response === 'empty') message = 'Request parameters should not be empty.';
            else if (result.response === 'not_found') message = 'No record found.';
            $('.alert.alert-warning').removeClass('d-none').find('p.message').html(message);
          }
        },
        error: function(error) {
          $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Error updating claim.');
        },
        complete: function() {
          $('#loader').addClass('hidden');
          setTimeout(function() {
            $('.alert').addClass('d-none');
          }, 2000);
        },
      });
    });
  </script>

  <!-- Video script -->

  <script>
    // Function to show conversion help
    function showConversionInfo(format) {
      document.getElementById('formatPlaceholder').textContent = format;
      document.getElementById('conversionText').textContent =
        `To play ${format.toUpperCase()} videos in your browser, convert them to MP4 format:`;

      // Initialize Bootstrap modal if available
      if (typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(document.getElementById('conversionModal'));
        modal.show();
      } else {
        // Fallback if Bootstrap not available
        document.getElementById('conversionModal').style.display = 'block';
      }
    }

    // Close modal function
    function closeModal() {
      if (typeof bootstrap !== 'undefined') {
        const modal = bootstrap.Modal.getInstance(document.getElementById('conversionModal'));
        modal.hide();
      } else {
        document.getElementById('conversionModal').style.display = 'none';
      }
    }

    // Show download fallback when video playback fails
    function showDownloadFallback(index, fileUrl, format) {
      const fallback = document.getElementById('fallback-' + index);
      if (fallback) {
        fallback.style.display = 'block';
      }
    }

    // Enhanced error handling for Video.js
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize all video players
      const videoElements = document.querySelectorAll('video');
      videoElements.forEach((video) => {
        // Initialize Video.js if not already initialized
        if (!video.classList.contains('vjs-initialized')) {
          const player = videojs(video);

          player.ready(function() {
            this.on('error', function() {
              const videoContainer = this.el().closest('.video-item');
              const fallbackId = 'fallback-' + video.id.replace('videoPlayer', '');
              const fallback = document.getElementById(fallbackId);

              if (fallback) {
                fallback.style.display = 'block';
              }

              // Also ensure download link is visible
              const downloadLink = videoContainer.querySelector('a[download]');
              if (downloadLink) {
                downloadLink.style.display = 'inline-block';
              }
            });
          });
        }
      });
    });

    // Close modal when clicking outside
    window.onclick = function(event) {
      const modal = document.getElementById('conversionModal');
      if (event.target === modal) {
        closeModal();
      }
    }
  </script>
</body>

</html>