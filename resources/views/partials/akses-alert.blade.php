@if (session('error'))
    <div id="aksesAlert">
        <span class="alert-icon">⚠️</span>

        <div class="alert-content">
            <strong>Akses Tidak Tersedia</strong>
            <p>{{ session('error') }}</p>
        </div>

        <button type="button" onclick="document.getElementById('aksesAlert').remove()">
            &times;
        </button>
    </div>

    <style>
        #aksesAlert {
            position: fixed;
            top: 25px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 99999;
            width: 90%;
            max-width: 420px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #FFFFFF;
            border-left: 5px solid #B78B72;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(118, 87, 70, 0.15);
            color: #5F493D;
        }

        #aksesAlert .alert-icon {
            font-size: 25px;
        }

        #aksesAlert strong {
            color: #765746;
        }

        #aksesAlert p {
            font-size: 13px;
            margin: 5px 0 0;
            color: #8B6B56;
        }

        #aksesAlert button {
            margin-left: auto;
            border: none;
            background: none;
            color: #8B6B56;
            font-size: 24px;
            cursor: pointer;
        }

        #aksesAlert button:hover {
            color: #765746;
        }
    </style>
        <script>
        setTimeout(() => {
            const alertBox = document.getElementById('aksesAlert');
            if (alertBox) alertBox.remove();
        }, 4000);
    </script>
@endif
