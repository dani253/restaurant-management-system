<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .sec{
width: 100%;
height: 100vh;
}

.container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    max-width: 1200px;
    width: 100%;
    margin: 20px;
    /* background-color: white; */
    border-radius: 8px;
    padding: 20px;
}

.left-text, .right-text {
    flex: 1;
    padding: 40px;

}

.left-text h1, .right-text h1 {
    font-size: 2rem;
    margin-bottom: 10px;
}

.left-text p, .right-text p {
    font-size: 1.2rem;
    
}
.right-text p{
    float: right;
}

/* Responsive for smaller screens */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }
    img{
        left: -10%;
    }
     p{
        margin-top: 270px;
     }
    .left-text, .right-text {
        flex: none;
        width: 100%;
        text-align: center;
    }
}
    </style>
</head>
<body>
<div class="sec">
        <div class="container">
            <div class="left-text">
                <p>The Irresistible Taste <br> of Donuts</p>
            </div>
            <div class="right-text">
<p> The Sweet and Comforting <br> Taste of Donuts</p>            </div>
        </div>
    </div>
</body>
</html>