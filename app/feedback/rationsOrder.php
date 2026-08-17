<?php
return [
    'name' => 'rationsOrder',
    'title' => 'заказ еды',
    'form' => [
        'name' => [
            'type' => 'input',
            'label' => 'Имя',
            'placeholder' => 'Ваше имя',
            'rules' => 'required|string|max:250',
        ],
        'phone' => [
            'type' => 'phone',
            'label' => 'Телефон',
            'placeholder' => 'Номер телефона',
            'rules' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:9',
        ],
        'address' => [
            'type' => 'input',
            'label' => 'address',
            'placeholder' => 'Ваш address',
            'rules' => 'required|string|max:250',
        ],
        'programTitle' => [
            'type' => 'text',
            'label' => 'Программа',
            'rules' => 'required|string|max:250',
        ],
        'selectedModalType' => [
            'type' => 'radio',
            'label' => 'Количество блюд в день',
            'rules' => 'required|string|max:250',
        ],
        'selectedModalDays' => [
            'type' => 'radio',
            'label' => 'Количество дней',
            'rules' => 'required|string|max:250',
        ],
    ],
    'button' => 'Отправить',
];
