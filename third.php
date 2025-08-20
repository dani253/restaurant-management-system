<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
.third{
width: 100%;
height: 100vh;
/* background-color: aliceblue; */
}
.content-container {
    display: flex;
    flex-wrap: wrap;
    max-width: 1200px;
    width: 100%;
    margin: 20px;
    /* background-color: white; */
    border-radius: 8px;
    /* box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); */
}

.image-section {
    flex: 1;
    padding: 20px;
}

.image-section img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    position: relative;
}

.text-section {
    flex: 1;
    padding: 20px;
    margin-top: 200px;
}

.text-section h1 {
    font-size: 2rem;
    margin-bottom: 10px;
}

.text-section p {
    font-size: 1.2rem;
}

/* Responsive design for smaller screens */
@media (max-width: 768px) {
    .content-container {
        flex-direction: column;
    }

    .image-section, .text-section {
        flex: none;
        width: 100%;
    }

    .text-section {
        text-align: center;
    }
    #rock{
margin-top: 1000px;

}
}
    </style>
</head>
<body>
<div class="third">
        <div class="content-container">
            <div class="image-section">
                <img id="rock" src="img/main (1).png" alt="Example Image">
            </div>
            <div class="text-section">
                <h1>About</h1>
<p>Donuts are a popular and comforting treat enjoyed by people worldwide. br These round, fried dough confections are typically light, fluffy, and slightly chewy, with an irresistible outer crisp. They come in various styles, from the simple, classic glazed donut to more elaborate versions filled with creams, jams, or topped with sprinkles, icing, or even bacon.</p>            </div>
        </div>
    </div>
</body>
</html>