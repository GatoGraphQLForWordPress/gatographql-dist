<?php

declare (strict_types=1);
namespace PoPCMSSchema\CustomPostMutations\TypeResolvers\InputObjectType;

/** @internal */
class RootCreateCustomPostInputObjectTypeResolver extends \PoPCMSSchema\CustomPostMutations\TypeResolvers\InputObjectType\AbstractCreateOrUpdateCustomPostInputObjectTypeResolver implements \PoPCMSSchema\CustomPostMutations\TypeResolvers\InputObjectType\CreateCustomPostInputObjectTypeResolverInterface
{
    public function getTypeName() : string
    {
        return 'RootCreateCustomPostInput';
    }
    public function getTypeDescription() : ?string
    {
        return $this->__('Input to create a custom post', 'gatographql');
    }
    protected function addCustomPostInputField() : bool
    {
        return \false;
    }
    protected function addCustomPostParentInputField() : bool
    {
        return \true;
    }
}
