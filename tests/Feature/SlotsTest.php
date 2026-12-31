<?php

declare(strict_types=1);

use Juaniquillo\BackendComponents\Components\DefaultContentsComponent;
use Juaniquillo\FluxBackendComponents\FluxBackendComponent;
use Juaniquillo\FluxBackendComponents\FluxComponentEnum;

it('stores named slots', function () {
    $component = (new FluxBackendComponent(FluxComponentEnum::MODAL))
        ->setSlot('trigger', 'Open modal');

    expect($component->getSlot('trigger'))->toBe('Open modal')
        ->and($component->hasSlot('trigger'))->toBeTrue()
        ->and($component->hasSlot('missing'))->toBeFalse()
        ->and($component->getSlot('missing'))->toBeNull()
        ->and($component->getSlots())->toBe(['trigger' => 'Open modal']);
});

it('overwrites a slot set twice and in batch', function () {
    $component = (new FluxBackendComponent(FluxComponentEnum::MODAL))
        ->setSlot('trigger', 'First')
        ->setSlot('trigger', 'Second')
        ->setSlots(['footer' => 'Footer content']);

    expect($component->getSlots())->toBe(['trigger' => 'Second', 'footer' => 'Footer content']);
});

it('appends content to a slot', function () {
    $component = (new FluxBackendComponent(FluxComponentEnum::MODAL))
        ->addToSlot('trigger', 'First')
        ->addToSlot('trigger', 'Second');

    expect($component->getSlot('trigger'))->toBe(['First', 'Second']);
});

it('leaves slots out of the exported array', function () {
    $component = (new FluxBackendComponent(FluxComponentEnum::MODAL))
        ->setSlot('trigger', 'Open modal')
        ->setContent('Body');

    expect($component->toArray())->not->toHaveKey('slots');
});

it('processes slots into the attribute bag without merging them into attributes', function () {
    $component = (new FluxBackendComponent(FluxComponentEnum::MODAL))
        ->setSlot('trigger', 'Open modal')
        ->setAttribute('id', 'profile-modal');

    $bag = $component->getAttributeBag();

    expect($bag->getSlots())->toHaveKey('trigger')
        ->and($bag->getSlots()['trigger'])->toBeInstanceOf(DefaultContentsComponent::class)
        ->and($bag->getSlots()['trigger']->getContents())->toBe(['Open modal'])
        ->and($bag->getAttributesAndProps())->toBe(['id' => 'profile-modal']);
});

it('renders the modal trigger slot', function () {
    $component = (new FluxBackendComponent(FluxComponentEnum::MODAL))
        ->setAttribute('name', 'profile-modal')
        ->setSlot('trigger', 'OpenModal')
        ->setContent('ModalBody');

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('OpenModal')
        ->assertSee('ModalBody');
});

it('renders component instances in slots', function () {
    $trigger = (new FluxBackendComponent(FluxComponentEnum::BUTTON))->setContent('OpenModal');

    $component = (new FluxBackendComponent(FluxComponentEnum::MODAL))
        ->setAttribute('name', 'profile-modal')
        ->setSlot('trigger', $trigger)
        ->setContent('ModalBody');

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('OpenModal')
        ->assertSee('ModalBody');
});
