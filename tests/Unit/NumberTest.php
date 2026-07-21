<?php

use HoussamOuatmani\FluentPhp\Fluent;

describe("Number", function () {

    it("Should perform arithmetic operations and return the expected value", function () {
        $number = Fluent::num(10)
            ->add(5)
            ->sub(3)
            ->mul(2)
            ->div(4)
            ->mod(3);

        expect($number->get())->toBe(0);
        expect($number->value())->toBe(0);
        expect($number->toString())->toBe("0");
        expect((string) $number)->toBe("0");
    });

    it("Should handle absolute, power, rounding, ceiling, and flooring", function () {
        expect(Fluent::num(-2.7)->abs()->get())->toBe(2.7);
        expect(Fluent::num(2)->pow(3)->get())->toBe(8);
        expect(Fluent::num(2.345)->round(2)->get())->toBe(2.35);
        expect(Fluent::num(2.1)->ceil()->get())->toBe(3);
        expect(Fluent::num(2.9)->floor()->get())->toBe(2);
    });

    it("Should negate values and identify even/odd numbers", function () {
        expect(Fluent::num(4)->negate()->get())->toBe(-4);
        expect(Fluent::num(4)->isEven())->toBeTrue();
        expect(Fluent::num(4)->isOdd())->toBeFalse();
        expect(Fluent::num(5)->isEven())->toBeFalse();
        expect(Fluent::num(5)->isOdd())->toBeTrue();
    });

    it("Should evaluate between, positive, and negative checks", function () {
        expect(Fluent::num(5)->between(3, 5))->toBeTrue();
        expect(Fluent::num(5)->between(3, 5, false))->toBeFalse();
        expect(Fluent::num(5.5)->between(5, 6))->toBeTrue();
        expect(Fluent::num(0)->isPositive())->toBeFalse();
        expect(Fluent::num(0)->isNegative())->toBeFalse();
        expect(Fluent::num(1)->isPositive())->toBeTrue();
        expect(Fluent::num(-1)->isNegative())->toBeTrue();
    });

    it("Should throw exceptions for invalid division and modulo operations", function () {
        expect(fn () => Fluent::num(10)->div(0))->toThrow(InvalidArgumentException::class);
        expect(fn () => Fluent::num(10)->mod(0))->toThrow(InvalidArgumentException::class);
    });
});
