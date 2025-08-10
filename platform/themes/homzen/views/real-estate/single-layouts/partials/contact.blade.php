
    <div @class(['widget-box single-property-contact', $class ?? null])>
        <div class="h7 title fw-7">{{ __('Contact Agency') }}</div>
       

        {!! apply_filters('property_right_details_info', null, $property) !!}

        {!! apply_filters('before_consult_form', null, $property) !!}

        {!! \Botble\RealEstate\Forms\Fronts\ConsultForm::create()
            ->formClass('contact-form')
            ->setFormInputWrapperClass('ip-group')
            ->modify('content', 'textarea', ['attr' => ['class' => '']])
            ->modify('submit', 'submit', ['attr' => ['class' => 'tf-btn primary w-100']])
            ->add('type', 'hidden', ['attr' => ['value' => 'property']])
            ->add('data_id', 'hidden', ['attr' => ['value' => $property->getKey()]])
            ->addBefore('content', 'data_name', 'text', ['label' => false, 'attr' => ['value' => $property->name, 'disabled' => true]])
            ->renderForm()
        !!}

        {!! apply_filters('after_consult_form', null, $property) !!}
    </div>

