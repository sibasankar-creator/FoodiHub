<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Cancel Order | FoodieExpress</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #FF8C00 0%, #FFB347 100%);
        --danger: #E11D48;
        --text-dark: #1E293B;
        --text-slate: #64748B;
        --white: #ffffff;
        --border: #F1F5F9;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: var(--primary-gradient);
        padding: 20px;
    }

    .cancel-container {
        background: var(--white);
        width: 100%;
        max-width: 500px;
        padding: 40px;
        border-radius: 28px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        text-align: center;
    }

    .icon-box {
        width: 60px;
        height: 60px;
        background: #FFF1F2;
        color: var(--danger);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 24px;
    }

    h2 {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    p.subtitle {
        color: var(--text-slate);
        font-size: 15px;
        margin-bottom: 30px;
    }

    .reason-grid {
        text-align: left;
        margin-bottom: 25px;
    }

    .reason-option {
        display: block;
        position: relative;
        padding: 15px 15px 15px 45px;
        margin-bottom: 12px;
        border: 2px solid var(--border);
        border-radius: 16px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        transition: all 0.2s ease;
    }

    .reason-option:hover {
        border-color: #FFB347;
        background: #FFFBF5;
    }

    .reason-option input {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        accent-color: var(--danger);
    }

    /* Highlight selected option via JS or CSS focus-within */
    .reason-option:focus-within {
        border-color: var(--danger);
        background: #FFF1F2;
    }

    textarea {
        width: 100%;
        padding: 15px;
        border: 2px solid var(--border);
        border-radius: 16px;
        background: #F8FAFC;
        resize: none;
        height: 100px;
        font-size: 14px;
        margin-bottom: 25px;
        outline: none;
        transition: border-color 0.2s;
    }

    textarea:focus {
        border-color: var(--text-slate);
    }

    .btn-group {
        display: flex;
        gap: 15px;
    }

    .btn {
        flex: 1;
        padding: 14px;
        border-radius: 16px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-secondary {
        background: #F1F5F9;
        color: var(--text-slate);
        border: none;
    }

    .btn-secondary:hover {
        background: #E2E8F0;
    }

    .btn-danger {
        background: var(--danger);
        color: white;
        border: none;
        box-shadow: 0 10px 15px -3px rgba(225, 29, 72, 0.3);
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 20px -3px rgba(225, 29, 72, 0.4);
        filter: brightness(1.1);
    }
    </style>
</head>

<body>

    <div class="cancel-container">
        <div class="icon-box">✕</div>
        <h2>Cancel Order?</h2>
        <p class="subtitle">We're sorry to see you go. Please let us know why you are cancelling.</p>

        <form action="cancle_order.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo $_GET['id']; ?>">

            <div class="reason-grid">
                <label class="reason-option">
                    <input type="radio" name="reason" value="Too long" required>
                    Delivery time is too long
                </label>
                <label class="reason-option">
                    <input type="radio" name="reason" value="Mistake">
                    Ordered by mistake
                </label>
                <label class="reason-option">
                    <input type="radio" name="reason" value="Price">
                    Found a better price elsewhere
                </label>
                <label class="reason-option">
                    <input type="radio" name="reason" value="Change of mind">
                    Changed my mind
                </label>
            </div>

            <textarea name="additional_feedback" placeholder="Anything else we should know? (Optional)"></textarea>

            <div class="btn-group">
                <a href="./menu_section/menu.php" class="btn btn-secondary">Keep Order</a>
                <button type="submit" name="confirm_cancel" class="btn btn-danger">Conform to Cancle</button>
            </div>
        </form>
    </div>

</body>

</html>