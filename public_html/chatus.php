<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>24K Resort | Chat Us</title>

    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <link rel="shortcut icon" type="x-icon" href="images/websiteicon.png">
    <link rel="stylesheet" href="css/chatus.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <?php include 'includes/navbar.php'; ?>

    <style>
        .suggestions {
            font-size: 0.7rem;
            position: absolute;
            width: 300px;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 5px;
            z-index: 1;
        }

        .suggestion {
            display: inline-block;
            padding: 10px;
            cursor: pointer;
        }

        .suggestion:hover {
            background-color: transparent;
        }

        .wrapper {
            position: relative;
        }

        .suggestions {
            font-size: 0.7rem;
            position: absolute;
            width: 100%;
            top: -55px;
            background-color: #fff;
            border-top: none;
            border-radius: 10px;
            z-index: 1;
        }

        .suggestion {
            padding: 10px;
            cursor: pointer;
        }

        .suggestion:hover {
            background-color: transparent;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="title">24K Resort Chatbot Inquiry</div>
        <div class="form">
            <div class="bot-inbox inbox">
                <div class="icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="msg-header">
                    <p>Hello, how can I help you?</p>
                </div>
            </div>
            <form action="" method="POST">
                <div class="typing-field">
                    <div class="input-data">
                        <input id="input" type="text" name="input" placeholder="Type something here..." required>
                        <div id="suggestions" class="suggestions"></div>
                        <button type="button" id="send-btn"><i class="ri-send-plane-fill"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            function showSuggestions() {
                var userInput = $('#input').val();
                $.ajax({
                    url: 'get_suggestions.php',
                    type: 'post',
                    data: { userInput: userInput },
                    success: function (response) {
                        $('#suggestions').html(response);
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            $('#input').on('input', function () {
                showSuggestions();
            });

            $('#suggestions').on('click', '.suggestion', function () {
                var selectedSuggestion = $(this).text();
                $('#input').val(selectedSuggestion);
                $('#suggestions').empty();
            });

            $('#input').on('blur', function () {
                setTimeout(function () {
                    $('#suggestions').empty();
                }, 200);
            });
        });
    </script>

</body>
<!-- <script type="text/javascript" src="js/chatus.js"></script> -->
<?php require 'js/chatus.php'; ?>

</html>