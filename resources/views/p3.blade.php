<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Soal Essay: Document Object Model</title>

    {{-- ====== Inline CSS ====== --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #fdfdfd;
        }

        h1 {
            color: #333;
        }

        img {
            width: 120px;
            height: 120px;
            margin: 5px;
            cursor: pointer;
            border: 2px solid transparent;
            border-radius: 8px;
            transition: transform 0.3s, border-color 0.3s;
        }

        img:hover {
            transform: scale(1.05);
            border-color: #999;
        }

        #basket {
            margin-top: 25px;
            padding: 15px;
            border-style: solid;
            border-width: 2px;
            border-color: #666;
            min-height: 100px;
            border-radius: 8px;
        }

        #basket img {
            width: 80px;
            height: 80px;
            margin: 5px;
            cursor: pointer;
        }

        input[type="button"] {
            margin-right: 10px;
            padding: 8px 12px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            transition: background-color 0.3s;
        }

        input[type="button"]:hover {
            background-color: #0056b3;
        }

        /* ===== Custom Dialog Box ===== */
        .overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .dialog-box {
            background: white;
            width: 350px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            font-family: Arial, sans-serif;
        }

        .dialog-header {
            background: #444;
            color: white;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dialog-header span {
            font-weight: bold;
        }

        .dialog-header button {
            background: transparent;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .dialog-content {
            padding: 20px;
            text-align: center;
        }

        .dialog-content input[type="text"] {
            width: 80%;
            padding: 5px;
            margin-top: 10px;
        }

        .dialog-buttons {
            text-align: right;
            padding: 10px 20px 20px 20px;
        }

        .dialog-buttons button {
            margin-left: 10px;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-ok {
            background-color: #007bff;
            color: white;
            border: none;
        }

        .btn-cancel {
            background-color: #aaa;
            color: white;
            border: none;
        }

        /* Styling tombol back */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px 24px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .back-btn:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

    </style>
</head>
<body id="bd">
    <h1>Soal Essay: Document Object Model</h1>

    <div>
        <img id="img1" src="{{ asset('img/flo1.jpg') }}">
        <img id="img2" src="{{ asset('img/flo2.jpg') }}">
        <img id="img3" src="{{ asset('img/flo3.jpg') }}">
    </div>

    <div>
        <p id="text1">
            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
    </div>

    <form action="#">
        <input type="button" id="chtext" value="Change Text Color">
        <input type="button" id="bccol" value="Change Background Color">
    </form>

    <div id="basket">
        <p id="basketstat">The flower basket currently contains 0 flowers.</p>
    </div>

    <!-- Tombol back --> 
     <div class="text-center mt-5"> 
        <a href="{{ url('/') }}" class="back-btn"> 
            Back Page <i class="fas fa-arrow-left"></i> 
        </a> 
    </div> 

    {{-- ===== Inline JavaScript ===== --}}
    <script>
        let flowerCount = 0;

        window.onload = function() {
            document.getElementById("img1").addEventListener("click", function() {
                addFlowerToBasket(this.src);
            });
            document.getElementById("img2").addEventListener("click", function() {
                addFlowerToBasket(this.src);
            });
            document.getElementById("img3").addEventListener("click", function() {
                addFlowerToBasket(this.src);
            });

            document.getElementById("chtext").addEventListener("click", function() {
                showColorDialog('text');
            });
            document.getElementById("bccol").addEventListener("click", function() {
                showColorDialog('background');
            });
        };

        function addFlowerToBasket(imageSrc) {
            const newFlower = document.createElement("img");
            newFlower.src = imageSrc;
            newFlower.onclick = function() {
                removeFlowerFromBasket(newFlower);
            };
            document.getElementById("basket").appendChild(newFlower);
            flowerCount++;
            updateBasketStatus();
        }

        function removeFlowerFromBasket(flowerElement) {
            flowerElement.remove();
            flowerCount--;
            updateBasketStatus();
        }

        function updateBasketStatus() {
            document.getElementById("basketstat").textContent =
                "The flower basket currently contains " + flowerCount + " flower" + (flowerCount !== 1 ? "s." : ".");
        }

        function showColorDialog(type) {
            const overlay = document.createElement("div");
            overlay.className = "overlay";

            const dialog = document.createElement("div");
            dialog.className = "dialog-box";
            dialog.innerHTML = `
                <div class="dialog-header">
                    <span>JavaScript</span>
                    <button id="closeBtn">&times;</button>
                </div>
                <div class="dialog-content">
                    <p>Enter a ${type === 'text' ? 'text' : 'background'} color:</p>
                    <input type="text" id="colorInput" placeholder="e.g. red or #ff0000">
                </div>
                <div class="dialog-buttons">
                    <button class="btn-cancel" id="cancelBtn">Cancel</button>
                    <button class="btn-ok" id="okBtn">OK</button>
                </div>
            `;
            overlay.appendChild(dialog);
            document.body.appendChild(overlay);

            const closeDialog = () => overlay.remove();

            document.getElementById("closeBtn").onclick = closeDialog;
            document.getElementById("cancelBtn").onclick = closeDialog;
            document.getElementById("okBtn").onclick = function() {
                const color = document.getElementById("colorInput").value.trim();
                if (type === 'text') {
                    document.getElementById("text1").style.color = color;
                    document.querySelector("h1").style.color = color;
                } else {
                    document.getElementById("bd").style.backgroundColor = color;
                }
                closeDialog();
            };

            document.getElementById("colorInput").addEventListener("keydown", e => {
                if (e.key === "Enter") {
                    document.getElementById("okBtn").click();
                }
            });

            overlay.addEventListener("click", e => {
                if (e.target === overlay) closeDialog();
            });
        }
    </script>
</body>
</html>
