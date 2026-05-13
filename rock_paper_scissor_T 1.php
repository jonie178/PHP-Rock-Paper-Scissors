<?php
$choices = array("Rock", "Paper", "Scissors");
$user = '';
$bot = '';
$result = '';
$winMessage = '';
$loseMessage = '';

if (isset($_POST['choice'])) {
    $user = $_POST['choice'];
    $bot = $choices[array_rand($choices)];
    
    if($user === $bot){
        $result = "It's a draw";
        $winMessage = "Player 1: Draw!";
        $loseMessage = "Player 2: Draw!";
    } elseif(
        ($user === "Rock" And $bot === "Scissors") or
        ($user === "Paper" And $bot === "Rock") or
        ($user === "Scissors" And $bot === "Paper")
    ){
        $result = "You win! $user beats $bot.";
        $winMessage = "Player 1: Win!";
        $loseMessage = "Player 2: Sorry you Lose!";
    } else {
        $result = "You lose! $bot beats $user.";
        $winMessage = "Player 2: Win!";
        $loseMessage = "Player 1: Sorry you Lose!";
    }
}

if (isset($_POST['reset'])) {
    $result = '';
    $user = '';
    $bot = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rock Paper Scissors Game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
            background-color: rgb(135, 206, 250);
        }
        .choice-btn img {
            width: 180px;
            height: 180px;
            margin: 10px;
            cursor: pointer;
        }
        .reset-btn button {
            background-color: #2196f3;
            color: white;
            font-size: 16px;
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
        }
        .reset-btn button:hover {
            background-color: #0d8ddb;
        }
        h1 {
            color: darkblue;
            text-align: center;
        }
        p {
            color: MidnightBlue;
            font-size: 18px;
        }
        .box {
            background: white;
            border-radius: 15px;
            padding: 20px;
            width: 350px;
            margin: 0 auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .result {
            margin-top: 20px;
        }
        .result h2 {
            color: red;
            margin-bottom: 10px;
        }
        .loser {
            color: green;
        }
        .winner {
            color: readdir;
            font-weight: bold;
        }
        .outcome_pic {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin-top: 20px;
        }
        .outcome_pic img {
                width: 100px;
                height: 100px;
            }

    </style>
</head>
<body>

    <h1>Rock, Paper, Scissors!</h1>

    <form method="post">
        <button type="submit" name="choice" value="Rock" class="choice-btn">
            <img src="rock.png" alt="Rock">
        </button>
        <button type="submit" name="choice" value="Paper" class="choice-btn">
            <img src="paper.png" alt="Paper">
        </button>
        <button type="submit" name="choice" value="Scissors" class="choice-btn">
            <img src="scissors.png" alt="Scissors">
        </button>
    </form>
    
    <div class = "box">
        <?php 
        if ($user and $bot) {?>
            <div class = "result">
                <h2><?php echo $result; ?></h2>
                <p class = "winner"><?php echo $winMessage; ?></p>
                <p class = "loser"><?php echo $loseMessage; ?></p>
            </div>
            <div class="outcome_pic">
                <div>
                    <img src="<?php echo $user; ?>.png" alt="<?php echo $user; ?>" />
                    <p><strong>Player 1:</strong> <?php echo $user; ?></p>
                </div>
                <div>
                    <img src="<?php echo $bot; ?>.png" alt="<?php echo $bot; ?>" />
                    <p><strong>Player2:</strong> <?php echo $bot; ?></p>
                </div>
            </div>

        <?php } ?>
        <form method="post" class="reset-btn">
        <button type="submit" name="reset">Reset</button>
    </form>
    </div>
</body>
</html>
