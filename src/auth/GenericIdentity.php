<?php declare(strict_types=1);
/*
 * This file is part of the Gabbro Project: https://github.com/Gabbro-PHP
 *
 * Copyright (c) 2025 Daniel Bergløv, License: MIT
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software
 * and associated documentation files (the "Software"), to deal in the Software without restriction,
 * including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense,
 * and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so,
 * subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO
 * THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.
 * IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
 * WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR
 * THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

namespace gabbro\auth;

/**
 * GenericIdentity is a simple implementation of the {@see Identity} interface.
 *
 * It acts as a container for an identity’s ID, name, label, and roles without relying
 * on any external persistence or lookups. All values are manually provided and managed
 * through setters and helper methods.
 *
 * This makes it suitable for:
 *  - Unit testing where a lightweight identity is needed.
 *  - Temporary or system-generated identities.
 *  - Applications that want to construct identities programmatically rather than direct database lookup.
 */
class GenericIdentity implements Identity {

    /**
     * @ignore
     *
     * @var -1|int<0,max>
     */
    protected int $id;

    /**
     * @ignore
     *
     * @var string
     */
    protected string $name;

    /**
     * @ignore
     *
     * @var string|null
     */
    protected string|null $label;

    /**
     * @ignore
     *
     * @var array<string,bool>
     */
    protected array $roles = [];
    
    /**
     * Construct a new GenericIdentity.
     *
     * If no name or label is provided, they will be derived automatically from the ID:
     *  - `ID_PRIVILEGED` - name = "privileged"
     *  - `ID_TRANSIENT`  - name = "transient"
     *  - other IDs       - name = "persistent"
     *
     * @param -1|int<0,max> $id         The identity ID.
     * @param string|null $name         Optional technical name.
     * @param string|null $label        Optional display label.
     */
    public function __construct(int $id = 0, ?string $name = null, ?string $label = null) {
        $this->id = $id;
        $this->name = $name ?: $this->id == Identity::ID_PRIVILEGED ? "privileged" : ($this->id != Identity::ID_TRANSIENT ? "persistent" : "transient");
        $this->label = $label ?: ucfirst($this->name);
    }
    
    /**
     * Reset this identity to a transient (guest) state.
     *
     * @return void
     */
    public function clear(): void {
        $this->id = 0;
        $this->name = "transient";
        $this->label = null;
        $this->roles = [];
    }
    
    /**
     * {@inheritdoc}
     *
     * @override {@see Identity::hasRole()}
     */
    public function hasRole(string ...$role): bool {
        if ($this->id == Identity::ID_PRIVILEGED || $this->id == Identity::ID_TRANSIENT) {
            return $this->id == Identity::ID_PRIVILEGED;
        }
        
        foreach ($role as $r) {
            if (isset($this->roles[$r])) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * {@inheritdoc}
     *
     * @override {@see Identity::getRoleList()}
     */
    public function getRoleList(): iterable {
        return array_keys($this->roles);
    }
    
    /**
     * {@inheritdoc}
     *
     * @override {@see Identity::getId()}
     */
    public function getId(): int {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     *
     * @override {@see Identity::getName()}
     */
    public function getName(): string {
        return $this->name;
    }

    /**
     * {@inheritdoc}
     *
     * @override {@see Identity::getLabel()}
     */
    public function getLabel(): string {
        if (empty($this->label)) {
            return ucfirst($this->name);
        }
        
        return $this->label;
    }
    
    /**
     * Set a new display label for this identity.
     *
     * @param string|null $label    The label to set, or null to reset.
     *
     * @return void
     */
    public function setLabel(string|null $label): void {
        $this->label = $label;
    }
    
    /**
     * Replace the entire set of roles for this identity.
     *
     * Any previously assigned roles are removed.
     *
     * @param string ...$roles      The roles to assign.
     *
     * @return void
     */
    public function setRoles(string ...$roles): void {
        $this->roles = [];

        foreach ($roles as $r) {
            $this->roles[$r] = true;
        }
    }

    /**
     * Add one or more roles to this identity.
     *
     * Existing roles are preserved; duplicates are ignored.
     *
     * @param string ...$roles      The roles to add.
     *
     * @return void
     */
    public function addRoles(string ...$roles): void {
        foreach ($roles as $r) {
            $this->roles[$r] = true;
        }
    }
}

