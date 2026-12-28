<?php

namespace Leopaulo88\Asaas\Resources;

use Leopaulo88\Asaas\Entities\MyAccount\CommercialInfoResponse;
use Leopaulo88\Asaas\Entities\MyAccount\CommercialInfoUpdate;
use Leopaulo88\Asaas\Entities\MyAccount\StatusResponse;

class MyAccountResource extends BaseResource
{
    public function status(): StatusResponse
    {
        $res = $this->get('/myAccount/status');

        return StatusResponse::fromArray($res);
    }

    /**
     * Retrieve the commercial data, including when it expires. It keeps working after the data expires,
     * when Asaas answers 403 to the other endpoints.
     *
     * @see https://docs.asaas.com/reference/recuperar-dados-comerciais
     */
    public function commercialInfo(): CommercialInfoResponse
    {
        return CommercialInfoResponse::fromArray($this->get('/myAccount/commercialInfo/'));
    }

    /**
     * Update or confirm the commercial data, which renews it for one year. Send every field:
     * Asaas may erase the ones left out, and incomeValue is required.
     *
     * @see https://docs.asaas.com/reference/atualizar-dados-comerciais
     */
    public function updateCommercialInfo(array|CommercialInfoUpdate $data): CommercialInfoResponse
    {
        if (is_array($data)) {
            $data = CommercialInfoUpdate::fromArray($data);
        }

        return CommercialInfoResponse::fromArray($this->post('/myAccount/commercialInfo/', $data->toArray()));
    }
}
