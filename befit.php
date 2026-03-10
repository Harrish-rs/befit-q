<?php
$year = date("Y");
?>

<!DOCTYPE html>
<html>
<head>
<title>BeFit Gym</title>

<style>

body{
margin:0;
font-family:Arial, sans-serif;
background:linear-gradient(120deg,#ff512f,#dd2476);
color:white;
}

/* Header */

header{
background:black;
padding:20px;
text-align:center;
font-size:40px;
font-weight:bold;
letter-spacing:3px;
}

/* Navigation */

nav{
background:#ff9800;
padding:12px;
text-align:center;
}

nav a{
color:white;
margin:20px;
font-size:18px;
font-weight:bold;
text-decoration:none;
}

/* Hero section */

.hero{
text-align:center;
padding:50px;
}

.hero img{
width:80%;
max-width:750px;
border-radius:15px;
transition:0.5s;
}

.hero img:hover{
transform:scale(1.1);
}

/* Section */

.section{
padding:40px;
text-align:center;
}

/* Cards */

.cards{
display:flex;
justify-content:center;
flex-wrap:wrap;
gap:25px;
}

.card{
background:white;
color:black;
width:260px;
border-radius:15px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,0.4);
transition:0.4s;
}

.card:hover{
transform:translateY(-10px);
}

.card img{
width:100%;
height:180px;
object-fit:cover;
transition:0.4s;
}

.card img:hover{
transform:scale(1.1);
}

.card h3{
padding:10px;
}

.card p{
padding:10px;
font-size:14px;
}

/* Gallery */

.gallery{
display:flex;
justify-content:center;
flex-wrap:wrap;
gap:20px;
padding:20px;
}

.gallery img{
width:250px;
border-radius:10px;
transition:0.5s;
}

.gallery img:hover{
transform:scale(1.15);
}

/* Footer */

footer{
background:black;
padding:20px;
text-align:center;
margin-top:40px;
}

</style>

</head>

<body>

<header>
💪 BeFit Gym
</header>

<nav>
<a href="#">Home</a>
<a href="#">Programs</a>
<a href="#">Gallery</a>
<a href="#">Contact</a>
</nav>

<div class="hero">

<h1>Forge Your Best Self</h1>
<p>Train Hard • Stay Strong • Live Fit</p>

<img src="https://images.unsplash.com/photo-1558611848-73f7eb4001ab">

</div>

<div class="section">

<h2>Our Programs</h2>

<div class="cards">

<div class="card">
<img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438">
<h3>Strength Training</h3>
<p>Build muscle and strength using modern gym equipment.</p>
</div>

<div class="card">
<img src="https://images.unsplash.com/photo-1594737625785-a6cbdabd333c">
<h3>Cardio</h3>
<p>Improve endurance and burn calories with intense cardio.</p>
</div>

<div class="card">
<img src="https://images.unsplash.com/photo-1518611012118-fab752c4d7c1">
<h3>Yoga</h3>
<p>Improve flexibility and mental peace through guided yoga.</p>
</div>

</div>

</div>

<div class="section">

<h2>Gym Gallery</h2>

<div class="gallery">

<img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48">
<img src="https://images.unsplash.com/photo-1517964603305-11c0f6f66012">
<img src="https://images.unsplash.com/photo-1579758629938-03607ccdbaba">
<img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd">

</div>

</div>

<footer>

<?php
echo "© $year BeFit Gym | Transform Your Body";
?>

</footer>

</body>
</html>