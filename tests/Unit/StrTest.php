<?php

use HoussamOuatmani\FluentPhp\Arr;
use HoussamOuatmani\FluentPhp\Fluent;

describe("Str", function () {

    it("Should return the given string", function () {
        $result = Fluent::str("Hello")->get();
        expect($result)->toBe("Hello");
    });

    it("Should support string transformations and metadata", function () {
        $result = Fluent::str(" hello world ")
            ->trim()
            ->upper()
            ->lower()
            ->title();

        expect($result->get())->toBe("Hello World");
        expect($result->length())->toBe(11);
        expect($result->toString())->toBe("Hello World");
        expect((string) $result)->toBe("Hello World");
    });

    it("Should convert between snake, kebab, studly and camel cases", function () {
        expect(Fluent::str("helloWorld")->snake()->get())->toBe("hello_world");
        expect(Fluent::str("hello-world")->snake()->get())->toBe("hello_world");
        expect(Fluent::str("HelloWorld")->kebab()->get())->toBe("hello-world");
        expect(Fluent::str("hello_world")->studly()->get())->toBe("HelloWorld");
        expect(Fluent::str("hello-world")->studly()->get())->toBe("HelloWorld");
        expect(Fluent::str("hello_world")->camel()->get())->toBe("helloWorld");
        expect(Fluent::str("hello-world")->camel()->get())->toBe("helloWorld");
    });

    it("Should trim, append, prepend, replace, contains, substr and limit strings", function () {
        $subject = Fluent::str("  Laravel fluent ");

        expect($subject->trim()->get())->toBe("Laravel fluent");
        expect($subject->append(" helper")->get())->toBe("Laravel fluent helper");
        expect($subject->prepend("The ")->get())->toBe("The Laravel fluent helper");
        expect($subject->replace("Laravel", "PHP")->get())->toBe("The PHP fluent helper");
        expect($subject->contains("PHP"))->toBeTrue();
        expect($subject->startsWith("The"))->toBeTrue();
        expect($subject->endsWith("helper"))->toBeTrue();
        expect($subject->substr(4, 3)->get())->toBe("PHP");
        expect(Fluent::str("A short string")->limit(50)->get())->toBe("A short string");
        expect(Fluent::str("This is a long sentence")->limit(10)->get())->toBe("This is...");
    });

    it("Should split and count words", function () {
        $subject = Fluent::str("  one  two three   ");

        expect($subject->words())->toBe(["one", "two", "three"]);
        expect($subject->wordCount())->toBe(3);
    });

    it("Should explode into Arr and preserve values", function () {
        $result = Fluent::str("a,b,c")->explode();

        expect($result)->toBeInstanceOf(Arr::class);
        expect($result->get())->toBe(["a", "b", "c"]);
    });
});
