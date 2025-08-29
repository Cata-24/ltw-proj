<?php
require_once('../action/check_session.php');
function drawRequest($action, $object) { ?> 
    <main>
        <div class="container">
        <?php
          if ($action == 'add-request'){
            drawFirstMsg($object);
            drawPayment($object);
          } else {
            if ($object->status == 'pending' && $object->userId == getUserId()) {
              drawPayment($object);
              drawSmallChat($object);
            } else {
              drawBigChat($object);
            }
          }
        ?>
        </div>
    </main>
    <script>
      function scrollToBottom() {
      const chats = document.querySelector('.chats');
        if (chats) {
          chats.scrollTop = chats.scrollHeight;
        }
      }
      window.onload = scrollToBottom;
    </script>
<?php } ?>

<?php function drawPayment($object) { ?>
  <div class="payment-container">
    <h2>Payment Information</h2>
    <form class="payment-form" method="post" action="../action/payment_simulation.php">
      <input type="hidden" name="objectID" value="<?=$object->id?>">
      <input type="hidden" name="object-type" value="<?=get_class($object)?>">
      <label for="card-name">Cardholder Name</label>
      <input type="text" id="card-name" name="card-name" placeholder="John Doe">
          
      <label for="card-number">Card Number</label>
      <input type="text" id="card-number" name="card-number" placeholder="1234 5678 9012 3456">
          
      <div class="row">
        <div>
          <label for="expiry">Expiration Date</label>
          <input type="text" id="expiry" name="expiry" placeholder="MM/YY">
        </div>
        <div>
          <label for="cvv">CVV</label>
          <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3" inputmode="numeric">
        </div>
      </div>
          
      <button type="submit"><strong>Place Request</strong></button>
    </form>

    <script>
      const cvvInput = document.getElementById('cvv');
      cvvInput.addEventListener('input', () => {
        cvvInput.value = cvvInput.value.replace(/\D/g, '').slice(0, 3);
      });
    </script>
  </div>
<?php } ?>


<?php function drawFirstMsg($service) { ?>
  <div class="chat-container">
    <h2>Want to discuss the service before starting?</h2>
      <div class="chat-intro">Send the freelancer a message below to ask questions, share details, or clarify anything before placing your request.</div>
      <form method="GET" action="../action/add_request_pending.php">
      <input type="hidden" name="service" value="<?=$service->id?>">
      <div class="chat-input-1">
        <textarea name="text" placeholder="Type a message..."></textarea>
      </div>
      <button type="submit" class="message-button"><strong>Send message</strong></button>
      </form>
  </div>
<?php } ?>

<?php function drawSmallChat($request) { ?>
  <div class="chat1-container">
    <div class="messages-title">Messages</div>
      <div class="chat-box">
        <div class="chats">
          <?php foreach ($request->getMessages() as $message) {
            if ($message->sender_id == getUserId()) { ?>
              <div class="freelancer-chat"><?=htmlspecialchars($message->text)?></div>
          <?php } else if ($message->receiver_id == getUserId()) { ?>
              <div class="client-chat"><?=htmlspecialchars($message->text)?></div>
          <?php }
          }?>
        </div>
        <div class="chat-input">
          <form id="form-1"  method="POST" action="../action/send_message.php">
            <input type="text" placeholder="Enter Message" name="msg">
            <input type="hidden" name="requestID" value="<?=$request->id?>">
            <button type="submit"><strong>Send</strong></button>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php
msg_script();
 } ?>

<?php function drawBigChat($request) { ?>
  <div class="chat2-container">
    <div class="messages-title">Messages</div>
    <div class="chat-box">
      <div class="chats">
        <?php foreach ($request->getMessages() as $message) {
          if ($message->sender_id == getUserId()) { ?>
            <div class="freelancer-chat-2"><?=htmlspecialchars($message->text)?></div>
          <?php } else if ($message->receiver_id == getUserId()) { ?>
            <div class="client-chat-2"><?=htmlspecialchars($message->text)?></div>
          <?php }
        }?>
      </div>
      <?php if ($request->status != 'completed') { ?>
        <div class="chat-input">
          <form id="form-2" method="POST" action="../action/send_message.php">
            <input type="text" placeholder="Enter Message" name="msg">
            <input type="hidden" name="requestID" value="<?=$request->id?>">
            <button type="submit"><strong>Send</strong></button>
          </form>
        </div>
      <?php } ?>
    </div>
  </div>
  <?php if (getUserId() == $request->userId && $request->status == 'progress') {?>
    <div class="complete-req">Complete</div>
    <script>
      const complete = document.querySelector('.complete-req');

      complete.addEventListener('click', () => {
        const form = new FormData();
        form.append('requestID', <?= $request->id ?>);

        fetch('../action/complete_request.php', {
          method: 'POST',
          body: form
        })
        .then(result => {
          if (!result.ok) {
            throw new Error(`HTTP error! status: ${result.status}`);
          }
          return result.text();
        })
        .then(data => {
          const chat = document.querySelector('.chat-input');
          complete.remove();
          chat.remove();
        })
        .catch(error => {
          console.error('AJAX Error:', error);
        });
      });
    </script>
<?php
  }
msg_script();
} ?>

<?php function msg_script() { ?>
  <script>
    let forms = document.getElementsByTagName('form');
    let form = forms[0];

    if (form.classList.contains("payment-form")) {
      form = forms[1];
    }
    const lastChar = (form.id).slice(-1);

    form.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(form);
      
    fetch('../action/send_message.php', {
      method: 'POST',
      body: formData
    })
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.text();
    })
    .then(data => {
      const chat = document.querySelector(".chats");
      let message = document.createElement('div');

      if (lastChar == "1") {
        message.className = "freelancer-chat";
      } else {
        message.className = "freelancer-chat-2";
      }

      const textbox = form.querySelector('input[name="msg"]');
      const messageText = formData.get('msg');
      message.textContent = messageText;
      chat.appendChild(message); 
      textbox.value = "";
    })
    .catch(error => {
      console.error('Error:', error);
    });
  });
  </script>
<?php } ?>