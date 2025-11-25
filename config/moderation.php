<?php

return [
    // Enable/disable moderation globally (default on)
    'enabled' => env('MODERATION_ENABLED', true),

    // Behavior when providers are not configured or time out
    // approve | reject | needs_review
    'fallback_decision' => env('MODERATION_FALLBACK', 'needs_review'),

    // Timeouts (ms) for any external checks (we use local-only now)
    'timeout_ms' => env('MODERATION_TIMEOUT_MS', 1800),

    // Optional semantic layer (disabled by default to avoid surprises)
    'semantic' => [
        // Default ON everywhere (can be disabled with env). Keep short timeouts and safe fallbacks.
        'enabled' => env('MODERATION_SEMANTIC_ENABLED', true),
        // Align with local service default port/path from tools/semantic_moderation/README.md
        'endpoint' => env('MODERATION_SEMANTIC_URL', 'http://127.0.0.1:5057/analyze'),
        'timeout_ms' => env('MODERATION_SEMANTIC_TIMEOUT_MS', 900),
    'secret' => env('MODERATION_SEMANTIC_SECRET', env('APP_ENV') === 'local' ? 'local-dev-secret' : ''),
        'thresholds' => [
            'reject' => (float) env('MODERATION_SEMANTIC_REJECT', 0.85),
            'review' => (float) env('MODERATION_SEMANTIC_REVIEW', 0.60),
        ],
    ],

    // Optional semantic layer for images (disabled by default)
    'semantic_image' => [
        // Default ON everywhere (can be disabled with env). Keep short timeouts and safe fallbacks.
        'enabled' => env('MODERATION_IMAGE_SEMANTIC_ENABLED', true),
        'endpoint' => env('MODERATION_IMAGE_SEMANTIC_URL', 'http://127.0.0.1:5058/analyze'),
        'timeout_ms' => env('MODERATION_IMAGE_SEMANTIC_TIMEOUT_MS', 900),
    'secret' => env('MODERATION_IMAGE_SEMANTIC_SECRET', env('APP_ENV') === 'local' ? 'local-dev-secret' : ''),
        'thresholds' => [
            'reject' => (float) env('MODERATION_IMAGE_SEMANTIC_REJECT', 0.85),
            'review' => (float) env('MODERATION_IMAGE_SEMANTIC_REVIEW', 0.65),
        ],
    ],

    // Thresholds for local checks
    'thresholds' => [
        // 1.0 block, 0.5 review, <0.5 allow (rough guidance for local scoring)
        'block' => 0.9,
        'review' => 0.5,
    ],

    // Local profanity/keyword filters (expanded starter list)
    'filters' => [
        // Profanity / General abusive language
        'profanity' => [
            'words' => [
                'fuck','motherfucker','cunt','bitch','asshole','assholes','bastard','bastards','dick','pussy','pussies','dicks','bitchy'
            ],
        ],
        // Sexual content
        'sexual' => [
            'words' => [
                'sexy','sex','sexual','sexualized','nsfw','porn','pornography','xxx',
                'erotic','nude','nudes','n00d','nud3','explicit','send nudes','onlyfans','fetish',
                'incest','bestiality'
            ],
            // Soft indicators -> needs_review by default
            'soft_words' => [
                'hot','lewd','send pics','horny','sexytime','sensual'
            ],
            // Soft regex patterns to catch common spelling variants (word boundaries applied in regex itself)
            'soft_patterns' => [
                '\\bhorn(?:y|ey|ie|ee)\\b',
                // handle separators like s\s*e\s*x\s*y compacted; we now also compact in code, but keep a simple fallback
                's\s*e\s*x\s*y'
            ],
        ],
        // Self-harm encouragement
        'self_harm' => [
            'words' => [
                'suicide','kill yourself','go kill yourself','kys','end my life','hang myself',
                'slit my wrists','overdose','od','cut myself','i want to die','i wish i were dead','dont want to live'
            ],
        ],
        // Violence and threats
        'violence' => [
            'words' => [
                'i will kill you','murder','i will stab you','i will shoot you','bomb','bombing','explosives',
                'beat you to death','massacre','bloodbath','assault','i\'ll beat you up','i\'ll hurt you'
            ],
        ],
        // Harassment (non-protected class)
        'harassment' => [
            'words' => [
                'go die','drink bleach','you should kill yourself','stfu','shut up','youre worthless','you\'re worthless',
                'youre trash','you\'re trash','idiot','moron','loser','dumb af','go away','clown','trash human'
            ],
        ],
        // Hate/extremism (keep slurs in a private file loaded at runtime)
        'hate' => [
            'words' => [
                'extremist propaganda','exterminate','dehumanize'
            ],
        ],
        // Illegal activities
        'illegal' => [
            'words' => [
                'sell cocaine','buy cocaine','sell heroin','buy heroin','sell meth','buy meth',
                'stolen credit cards','credit card dump','counterfeit money','fake id',
                'child sexual content','hack for hire','ddos for hire','exploit kit','malware builder',
                'pirated copy','torrent link','cracked software','dm to buy weed','ganja for sale'
            ],
        ],
        // Scams/solicitations
        'scam' => [
            'words' => [
                '100% guaranteed returns','investment scheme','crypto signals','cashapp flips',
                'free giveaway','whatsapp me','telegram me','join my telegram','dm me on whatsapp','bit.ly','airdrop claim'
            ],
        ],
    ],

    // Media constraints
    'media' => [
        'max_size_mb' => 5,
        'allowed_mimes' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'],
        // Rudimentary image heuristics toggle (false = off by default)
        'basic_nsfw_heuristics' => env('MODERATION_BASIC_NSFW', false),
    ],

    // Normalization tweaks (advanced)
    'normalization' => [
        'strip_invisible' => true,
        'compact_separators' => true,
    ],
];
