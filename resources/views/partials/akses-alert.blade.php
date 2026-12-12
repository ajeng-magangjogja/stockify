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
            background: #fff;
            border-left: 5px solid #BD6688;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(189,102,136,.2);
            color: #765464;
        }

        #aksesAlert .alert-icon {
            font-size: 25px;
        }

        #aksesAlert strong {
            color: #BD6688;
        }

        #aksesAlert p {
            font-size: 13px;
            margin: 5px 0 0;
        }

        #aksesAlert button {
            margin-left: auto;
            border: none;
            background: none;
            color: #BD6688;
            font-size: 24px;
            cursor: pointer;
        }
    </style>
@endif