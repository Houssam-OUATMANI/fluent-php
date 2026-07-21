<?php

use HoussamOuatmani\FluentPhp\Fluent;

describe("Arr", function () {

    it("Should manage basic array operations", function () {
        $collection = Fluent::arr([3, 1, 2]);

        expect($collection->get())->toBe([3, 1, 2]);
        expect($collection->all())->toBe([3, 1, 2]);
        expect($collection->count())->toBe(3);
        expect($collection->isEmpty())->toBeFalse();

        $collection->push(4);
        expect($collection->get())->toBe([3, 1, 2, 4]);

        $collection->prepend(0);
        expect($collection->get())->toBe([0, 3, 1, 2, 4]);

        $collection->merge([5, 6]);
        expect($collection->get())->toBe([0, 3, 1, 2, 4, 5, 6]);
    });

    it("Should support mapping, filtering, reducing, and each", function () {
        $collection = Fluent::arr([1, 2, 3, 4]);

        $collection->map(fn ($value) => $value * 2);
        expect($collection->get())->toBe([2, 4, 6, 8]);

        $collection->filter(fn ($value) => $value > 4);
        expect($collection->get())->toBe([2 => 6, 3 => 8]);

        expect($collection->reduce(fn ($carry, $value) => $carry + $value, 0))->toBe(14);

        $sum = 0;
        $collection->each(function ($value) use (&$sum) {
            $sum += $value;
        });
        expect($sum)->toBe(14);
    });

    it("Should handle unique, sort, sortKeys, diff, intersect, reverse and flatten", function () {
        $collection = Fluent::arr([3, 3, 1, 2]);

        $collection->unique();
        expect($collection->get())->toBe([0 => 3, 1 => 1, 2 => 2]);

        $collection->sort();
        expect($collection->get())->toBe([1, 2, 3]);

        $assoc = Fluent::arr(['b' => 2, 'a' => 1]);
        $assoc->sortKeys();
        expect($assoc->get())->toBe(['a' => 1, 'b' => 2]);

        $difference = Fluent::arr([1, 2, 3])->diff([2, 3]);
        expect($difference->get())->toBe([1]);

        $intersection = Fluent::arr([1, 2, 3])->intersect([2, 3, 4]);
        expect($intersection->get())->toBe([2, 3]);

        $reversed = Fluent::arr([1, 2, 3])->reverse();
        expect($reversed->get())->toBe([3, 2, 1]);

        $nested = Fluent::arr([1, [2, [3, 4]]]);
        $nested->flatten(2);
        expect($nested->get())->toBe([1, 2, 3, 4]);
    });

    it("Should expose keys, values, first, last, has and getAt", function () {
        $collection = Fluent::arr(['a' => 1, 'b' => 2]);
        $valuesOnly = Fluent::arr(['a' => 1, 'b' => 2]);

        expect($collection->keys())->toBe(['a', 'b']);
        expect($valuesOnly->values()->get())->toBe([1, 2]);
        expect($collection->first())->toBe(1);
        expect($collection->last())->toBe(2);
        expect($collection->has('a'))->toBeTrue();
        expect($collection->getAt('b'))->toBe(2);
        expect($collection->getAt('c', 'default'))->toBe('default');
    });

    it("Should support slice, chunk, pluck, groupBy, flip, toJson and toString", function () {
        $collection = Fluent::arr([1, 2, 3, 4]);

        expect($collection->slice(1, 2)->get())->toBe([1 => 2, 2 => 3]);
        expect(Fluent::arr([1, 2, 3, 4])->chunk(2)->get())->toBe([
            0 => [0 => 1, 1 => 2],
            1 => [2 => 3, 3 => 4],
        ]);

        $items = Fluent::arr([
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ]);

        expect($items->pluck('name')->get())->toBe(['Alice', 'Bob']);

        $grouped = Fluent::arr([
            ['type' => 'fruit', 'name' => 'apple'],
            ['type' => 'vegetable', 'name' => 'carrot'],
            ['type' => 'fruit', 'name' => 'banana'],
        ]);

        expect($grouped->groupBy('type')->get())->toBe([
            'fruit' => [
                ['type' => 'fruit', 'name' => 'apple'],
                ['type' => 'fruit', 'name' => 'banana'],
            ],
            'vegetable' => [
                ['type' => 'vegetable', 'name' => 'carrot'],
            ],
        ]);

        expect(Fluent::arr(['x', 'y'])->flip()->get())->toBe(['x' => 0, 'y' => 1]);
        expect(Fluent::arr([1, 2, 3])->toJson())->toBe('[1,2,3]');
        expect(Fluent::arr([1, 2, 3])->toString('|'))->toBe('1|2|3');
    });
});
