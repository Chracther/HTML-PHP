<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<style>
	body{
		background-color: mediumpurple;
	}
	.login{
		margin-top:50% ;
		background-color: rebeccapurple;
		text-align: center;
		color: floralwhite;
		width: 300px;
		padding-top: 2px;
	}
	.design{
	 	border-radius:10px ;
	 	margin: auto;
	 	width: 300px;
	 	background-color: rebeccapurple;
	}
	.input{
		margin-left: 10px;
		padding-bottom: 20px;
		border-spacing: 20px;
		
	}
	input{
		box-align: center;
		text-align: left;
		height: 30px;
		width: 93%;
		border-radius: 20px;
		display: inline-block;
	}
	.Button{
	 display: flex;
 	 align-items: center;
 	 justify-content: center;
 	 padding-bottom: 20px;
 	 padding-top: 10px;
	}
	button{
		height: 40px;
		width: 130px;
	}
	.top{
		margin-left: 5px;
		display: block;
		font-size: 20px;
	}
</style>
<body>
	<div class="design">
	<div class="login">
		<h1>LOGIN</h1>
	</div>
	<div class="input">
		<label style="color: whitesmoke;" class="top">Username</label>
		<input type="text" name="username;" style="text-indent: 10px; font-size: 15px;font-family: sans-serif;">
	</div>
	<div class="input">
		<label style="color: whitesmoke;" class="top">Password</label>
		<input type="text" name="username" style="text-indent: 10px; font-size: 15px; font-family: sans-serif;">
	</div>
<div class="Button">
	<button style="font-size: 20px;">Sign In</button>
</div>
</div>
</body>
</html>