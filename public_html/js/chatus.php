<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js">
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $("#send-btn").on("click", function () {
            submitData("insert");
        });
    });

    function submitData(action) {
        var data = {
            action: action,
            Messa_request: $("#input").val(),
        };
        $.ajax({
            url: 'crud_function/chatresponsefetching.php',
            type: 'post',
            data: data,
            success: function (response) {
                $value = $("#input").val();
                $msg = '<div class="user-inbox inbox"><div class="msg-header"><p>' + $value + '</p></div></div>';
                $(".form").append($msg);

                if (response == "nothing") {
                    $values = "Sorry, I don't understand that.";
                    $msg = '<div class="bot-inbox inbox"><div class="icon"><i class="fas fa-user"></i></div><div class="msg-header"><p>' + $values + '</p></div></div><br>';
                    $(".form").append($msg);
                } else {
                    $(".form").append(response);
                }

                // Delayed append and animation for follow-up message
                setTimeout(function () {
                    var followUpMsg = '<div class="bot-inbox inbox follow-up-msg"><div class="icon"><i class="fas fa-user"></i></div><div class="msg-header"><p>Thank you for using our website, is there anything I can help you with?</p></div></div><br>';
                    $(".form").append(followUpMsg);
                }, 1000);

                $("#input").val('');

                $('.form').animate({
                    scrollTop: $('.form').get(0).scrollHeight
                }, 1500);
            }
        });
    }

</script>