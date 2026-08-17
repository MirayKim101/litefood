<?php
return [
    'name' => 'CallBackForm',
    'title' => 'Обратная связь',
    'form' => [
        'name' => [
            'type' => 'input',
            'label' => 'Имя',
            'placeholder' => 'Ваше имя',
            'rules' => 'required|string|max:250',
        ],
        'email' => [
            'type' => 'input',
            'label' => 'Email',
            'placeholder' => 'Ваш email',
            'rules' => 'required|email',
        ],
        'phone' => [
            'type' => 'phone',
            'label' => 'Телефон',
            'placeholder' => 'Номер телефона',
            'rules' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:9',
        ],
        'message' => [
            'type' => 'textarea',
            'label' => 'Комментарий',
            'placeholder' => 'Комментарий',
            'rules' => 'required|string|max:1000',
        ],

    ],
    'button' => 'Отправить',
];
