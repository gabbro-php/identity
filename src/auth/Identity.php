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
 * The Identity interface defines a contract for representing users or
 * system-level principals within the application.
 *
 * Each identity is uniquely identified by an integer ID and may have a
 * machine-friendly name, a display label, and a set of roles that determine
 * its permissions.
 *
 * Special constants are defined for built-in identities:
 *  - {@see Identity::ID_PRIVILEGED}: super user, always has all roles.
 *  - {@see Identity::ID_TRANSIENT}: the guest/anonymous user, never has roles.
 *
 * Implementations are responsible for providing:
 *  - Role membership checks via {@see Identity::hasRole()}.
 *  - A complete list of roles via {@see Identity::getRoleList()}.
 *  - Access to the ID, name, and label of the identity.
 *
 * This interface can be implemented by authentication backends,
 * user models, or service accounts to unify how identities are
 * represented and queried throughout the system.
 */
interface Identity {
    
    /**
     * The id for the built-in super user.
     *
     * This identity acts as the default administrator and has all privileges,
     * regardless of group or role configuration.
     */
    public const ID_PRIVILEGED = -1;

    /**
     * The id for the built-in guest user.
     *
     * This identity acts as the transient/anonymous user and never has any
     * privileges, regardless of group or role configuration.
     */
    public const ID_TRANSIENT = 0;
    
    /**
     * Determine if this identity has one or more of the given roles.
     *
     * For built-in identities:
     *  - {@see Identity::ID_TRANSIENT} will always return `false`.
     *  - {@see Identity::ID_PRIVILEGED} will always return `true`.
     *
     * @param string ...$role   One or more role names to check.
     *
     * @return bool             `true` if at least one of the given roles is assigned,
     *                          `false` otherwise.
     */
    public function hasRole(string ...$role): bool;
    
    /**
     * Get a list of all roles assigned to this identity.
     *
     * @return iterable<string>     An iterable of role names.
     */
    public function getRoleList(): iterable;
    
    /**
     * Get the unique numeric identifier of this identity.
     *
     * May be:
     *  - `-1` for the privileged user.
     *  - `0` for the transient user.
     *  - Any positive integer for regular users.
     *
     * @return -1|int<0,max>    The identity ID.
     */
    public function getId(): int;

    /**
     * Get the technical name of this identity.
     *
     * The name should be unique, machine-friendly, and contain no whitespace.
     *
     * @return string   The identity name.
     */
    public function getName(): string;

    /**
     * Get the display label of this identity.
     *
     * Unlike {@see Identity::getName()}, the label is intended to be
     * human-readable and user-friendly.
     *
     * @return string   The identity label.
     */
    public function getLabel(): string;
}

