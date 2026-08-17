<?php

namespace Modules\Diets\App\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Diets\App\Models\Diet;
use Modules\Diets\App\Resources\Public\DietResource;

class DietController extends Controller
{
    public function index(): JsonResponse
    {
        $diets = Diet::active()->with([
            'types' => fn($query) => $query->where('is_active', true),
            'types.schedules.products'
        ])->get();

        return response()->json(DietResource::collection($diets));
    }

    public function prices()
    {
        $data = [
            [
                'title' => "Стройность",
                'types' => [
                    [
                        'title' => 'Трехразовое питание',
                        'prices' => [
                            [
                                'title' => '5 дней',
                                'value' => settings('slimness_three_five', 'shop')
                            ],
                            [
                                'title' => '7 дней',
                                'value' => settings('slimness_three_seven', 'shop')
                            ],
                            [
                                'title' => '20 дней',
                                'value' => settings('slimness_three_twenty', 'shop')
                            ],
                            [
                                'title' => '28 дней',
                                'value' => settings('slimness_three_twenty_eight', 'shop')
                            ]
                        ]
                    ],
                    [
                        'title' => 'Пятиразовое питание',
                        'prices' => [
                            [
                                'title' => '5 дней',
                                'value' => settings('slimness_five_five', 'shop')
                            ],
                            [
                                'title' => '7 дней',
                                'value' => settings('slimness_five_seven', 'shop')
                            ],
                            [
                                'title' => '20 дней',
                                'value' => settings('slimness_five_twenty', 'shop')
                            ],
                            [
                                'title' => '28 дней',
                                'value' => settings('slimness_five_twenty_eight', 'shop')
                            ]
                        ]
                    ]
                ],
            ],
            [
                'title' => "Фитнес",
                'types' => [
                    [
                        'title' => 'Трехразовое питание',
                        'prices' => [
                            [
                                'title' => '5 дней',
                                'value' => settings('fitness_three_five', 'shop')
                            ],
                            [
                                'title' => '7 дней',
                                'value' => settings('fitness_three_seven', 'shop')
                            ],
                            [
                                'title' => '20 дней',
                                'value' => settings('fitness_three_twenty', 'shop')
                            ],
                            [
                                'title' => '28 дней',
                                'value' => settings('fitness_three_twenty_eight', 'shop')
                            ]
                        ]
                    ],
                    [
                        'title' => 'Пятиразовое питание',
                        'prices' => [
                            [
                                'title' => '5 дней',
                                'value' => settings('fitness_five_five', 'shop')
                            ],
                            [
                                'title' => '7 дней',
                                'value' => settings('fitness_five_seven', 'shop')
                            ],
                            [
                                'title' => '20 дней',
                                'value' => settings('fitness_five_twenty', 'shop')
                            ],
                            [
                                'title' => '28 дней',
                                'value' => settings('fitness_five_twenty_eight', 'shop')
                            ]
                        ]
                    ]
                ],
            ],
            [
                'title' => "Атлет",
                'types' => [
                    [
                        'title' => 'Трехразовое питание',
                        'prices' => [
                            [
                                'title' => '5 дней',
                                'value' => settings('but_three_five', 'shop')
                            ],
                            [
                                'title' => '7 дней',
                                'value' => settings('but_three_seven', 'shop')
                            ],
                            [
                                'title' => '20 дней',
                                'value' => settings('but_three_twenty', 'shop')
                            ],
                            [
                                'title' => '28 дней',
                                'value' => settings('but_three_twenty_eight', 'shop')
                            ]
                        ]
                    ],
                    [
                        'title' => 'Пятиразовое питание',
                        'prices' => [
                            [
                                'title' => '5 дней',
                                'value' => settings('but_five_five', 'shop')
                            ],
                            [
                                'title' => '7 дней',
                                'value' => settings('but_five_seven', 'shop')
                            ],
                            [
                                'title' => '20 дней',
                                'value' => settings('but_five_twenty', 'shop')
                            ],
                            [
                                'title' => '28 дней',
                                'value' => settings('but_five_twenty_eight', 'shop')
                            ]
                        ]
                    ]
                ],
            ]
        ];
        return response()->json($data);
    }
}
