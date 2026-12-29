<?php
declare(strict_types=1);

/*
 * Property inventory for Prime Haven Properties.
 * Edit this array to add, update, or remove listings.
 */
$properties = [
    {
        "id": 1,
        "title": "Luxury 4-Bedroom Detached Duplex",
        "loc": "Lekki",
        "area": "Lekki Phase 1",
        "type": "sale",
        "kind": "duplex",
        "price": 185000000,
        "beds": 4,
        "baths": 5,
        "sqm": 420,
        "imgs": [
            "https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1000&q=80",
            "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80"
        ]
    },
    {
        "id": 2,
        "title": "Modern 3-Bedroom Bungalow",
        "loc": "Ajah",
        "area": "Sangotedo, Ajah",
        "type": "sale",
        "kind": "bungalow",
        "price": 75000000,
        "beds": 3,
        "baths": 4,
        "sqm": 280,
        "imgs": [
            "https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1000&q=80",
            "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&q=80"
        ]
    },
    {
        "id": 3,
        "title": "Serviced 3-Bedroom Apartment",
        "loc": "Victoria Island",
        "area": "Victoria Island",
        "type": "rent",
        "kind": "apartment",
        "price": 12000000,
        "beds": 3,
        "baths": 3,
        "sqm": 190,
        "imgs": [
            "https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1000&q=80",
            "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1000&q=80"
        ],
        "period": "/yr"
    },
    {
        "id": 4,
        "title": "Contemporary 3-Bedroom Terrace",
        "loc": "Ikeja",
        "area": "GRA, Ikeja",
        "type": "rent",
        "kind": "duplex",
        "price": 8500000,
        "beds": 3,
        "baths": 3,
        "sqm": 200,
        "imgs": [
            "https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1000&q=80",
            "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&q=80"
        ],
        "period": "/yr"
    },
    {
        "id": 5,
        "title": "Stylish 2-Bedroom Shortlet",
        "loc": "Lekki",
        "area": "Lekki Phase 1",
        "type": "shortlet",
        "kind": "shortlet",
        "price": 120000,
        "beds": 2,
        "baths": 2,
        "sqm": 110,
        "imgs": [
            "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1000&q=80",
            "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1000&q=80"
        ],
        "period": "/night"
    },
    {
        "id": 6,
        "title": "Skyline 1-Bedroom Shortlet",
        "loc": "Victoria Island",
        "area": "Victoria Island",
        "type": "shortlet",
        "kind": "shortlet",
        "price": 85000,
        "beds": 1,
        "baths": 1,
        "sqm": 75,
        "imgs": [
            "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1000&q=80",
            "https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1000&q=80"
        ],
        "period": "/night"
    }
];

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode($properties, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
