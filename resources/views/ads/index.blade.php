<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Advertisement #{{ $ad->id }}</title>
    <style>
        /* --- Advertisement styles --- */
        .ad-banner {
            box-sizing: border-box;
            width: 300px;
            max-width: 100%;
            margin: 0;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        }

        .ad-banner__media {
            margin: 0;
            line-height: 0;
        }

        .ad-banner__image {
            display: block;
            width: 100%;
            height: 250px;
            object-fit: cover;
            cursor: pointer;
        }

        .ad-banner__text {
            margin: 0;
            padding: 12px 14px;
            font-size: 15px;
            line-height: 1.4;
            color: #111827;
        }

        .ad-banner__label {
            display: block;
            padding: 6px 14px 0;
            font-size: 10px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    {{-- The advertisement built from the user's image + text. --}}
    <div id="ad-{{ $ad->id }}" class="ad-banner" data-ad-id="{{ $ad->id }}">
        <span class="ad-banner__label">Advertisement</span>
        <figure class="ad-banner__media">
            <img
                data-ad-image
                class="ad-banner__image"
                src="{{ $imageUrl }}"
                alt="{{ $ad->text }}"
            >
        </figure>
        <p class="ad-banner__text">{{ $ad->text }}</p>
    </div>

    {{-- Display logic + impression/click tracking. --}}
    <script src="{{ $scriptUrl }}"></script>
</body>
</html>
