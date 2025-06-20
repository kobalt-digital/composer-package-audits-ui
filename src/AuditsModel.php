<?php
namespace Kobalt\AuditsUi;

use ReflectionClass;
use Illuminate\Support\Str;
use OwenIt\Auditing\Auditable;
use Spatie\ModelInfo\ModelInfo;
use Spatie\ModelInfo\ModelFinder;
use Illuminate\Support\Collection;

class AuditsModel
{
    protected static $models;

    public static function all(): Collection
    {
        if (self::$models) {
            return self::$models;
        }

        self::$models = ModelFinder::all()->filter(
            fn($model) => array_key_exists(Auditable::class, class_uses($model))
        )->map(
            function ($model) {
                $name = str()->of((new ReflectionClass($model))->getShortName())
                    ->split('/(?=[A-Z])/')
                    ->join(' ');

                $relations = ModelInfo::forModel($model)->relations;

                $attributes = ModelInfo::forModel($model)->attributes->map(callback: function ($attribute) use ($relations) {
                    $label = $attribute->name;

                    $relation = $relations->filter(fn($relation) => str_contains(str()->of($attribute->name)->snake(), str()->of($relation->name)->snake()))->first();

                    $attribute->relation = $relation;

                    // TODO: Doesn't work for nested relations
                    if ($relation) {
                        $label = $relation->name;
                    }

                    $attribute->label = str()->of($label)->snake()->replace('_', ' ')->title()->toString();

                    $attribute->value = function ($item, $merge = []) use ($relation, $attribute) {
                        if (!$relation) {
                            try {
                                return $item->{$attribute->name};
                            } catch (\Exception $e) {
                                return '?';
                            }
                        }

                        $value = $item->{$relation->name};

                        if (!$value) {
                            return '-';
                        }

                        // If merge contains the old / new value of the relation, we can use that instead
                        if (isset($merge[$attribute->name])) {
                            $value = $relation->related::find($merge[$attribute->name]);
                        }

                        $column = collect(['name', 'full_name', 'first_name', 'last_name', 'title', 'username', 'company'])->first(fn($column) => isset($value->{$column}));

                        if (!$column) {
                            try {
                                $column = $value->getKeyName();
                            } catch (\Exception $e) {
                                // Work around for when $value is a many to many
                                return '-';
                            }
                        }

                        return $value->{$column};
                    };

                    $attribute->link = function ($item, $merge = []) use ($relation, $attribute) {
                        if (!$relation) {
                            return null;
                        }

                        $model = AuditsModel::all()->filter(fn($model) => $model->class === $relation->related)->first();

                        if (!$model) {
                            return null;
                        }

                        if (!$item->{$relation->name}) {
                            return null;
                        }

                        $id = $item->{$relation->name}->id;

                        // If merge contains the old / new value of the relation, we can use that instead
                        if (isset($merge[$attribute->name])) {
                            $id = $merge[$attribute->name];
                        }

                        return route('audits-ui.model.show', [$model->slug, $id]);
                    };

                    return $attribute;
                });

                return (object) [
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'class' => $model,
                    'attributes' => $attributes,
                    'relations' => $relations,
                ];
            }
        );

        return self::$models;
    }

    /**
     * @param $name
     *
     * @return object|null
     */
    public static function find($name): object|null
    {
        return self::all()->filter(fn($model) => $model->slug === $name)->first();
    }
}
