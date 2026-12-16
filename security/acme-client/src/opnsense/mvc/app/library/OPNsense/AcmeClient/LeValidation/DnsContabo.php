<?php

/*
 * Copyright (C) 2026 OPNsense contributor
 *
 * Redistribution and use in source and binary forms, with or without
 * modification, are permitted provided that the following conditions are met:
 *
 * 1. Redistributions of source code must retain the above copyright notice,
 *    this list of conditions and the following disclaimer.
 *
 * 2. Redistributions in binary form must reproduce the above copyright
 *    notice, this list of conditions and the following disclaimer in the
 *    documentation and/or other materials provided with the distribution.
 *
 * THIS SOFTWARE IS PROVIDED ``AS IS'' AND ANY EXPRESS OR IMPLIED WARRANTIES,
 * INCLUDING, BUT NOT LIMITED TO, THE IMPLIED WARRANTIES OF MERCHANTABILITY
 * AND FITNESS FOR A PARTICULAR PURPOSE ARE DISCLAIMED. IN NO EVENT SHALL THE
 * AUTHOR BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY,
 * OR CONSEQUENTIAL DAMAGES (INCLUDING, BUT NOT LIMITED TO, PROCUREMENT OF
 * SUBSTITUTE GOODS OR SERVICES; LOSS OF USE, DATA, OR PROFITS; OR BUSINESS
 * INTERRUPTION) HOWEVER CAUSED AND ON ANY THEORY OF LIABILITY, WHETHER IN
 * CONTRACT, STRICT LIABILITY, OR TORT (INCLUDING NEGLIGENCE OR OTHERWISE)
 * ARISING IN ANY WAY OUT OF THE USE OF THIS SOFTWARE, EVEN IF ADVISED OF THE
 * POSSIBILITY OF SUCH DAMAGE.
 */

namespace OPNsense\AcmeClient\LeValidation;

use OPNsense\AcmeClient\LeValidationInterface;
use OPNsense\Core\Config;

/**
 * Contabo API
 * @package OPNsense\AcmeClient
 */
class DnsContabo extends Base implements LeValidationInterface
{
    public function prepare()
    {
        $this->acme_env['Contabo_ClientID'] = (string)$this->config->dns_contabo_clientid;
        $this->acme_env['Contabo_ClientSecret'] = (string)$this->config->dns_contabo_secret;
        $this->acme_env['Contabo_APIUser'] = (string)$this->config->dns_contabo_user;
        $this->acme_env['Contabo_APIPassword'] = (string)$this->config->dns_contabo_password;
        // Optional Zone ID
        if (!empty((string)$this->config->dns_contabo_zone)) {
            $this->acme_env['Contabo_Zone'] = (string)$this->config->dns_contabo_zone;
        }
    }
}