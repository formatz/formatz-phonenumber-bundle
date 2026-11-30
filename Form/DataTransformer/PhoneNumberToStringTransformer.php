<?php
/**
 * Created by PhpStorm.
 * User: fabien
 * Date: 19.05.2017
 * Time: 14:53.
 */

namespace Formatz\Bundle\PhoneNumberBundle\Form\DataTransformer;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * @implements DataTransformerInterface<string, string>
 */
class PhoneNumberToStringTransformer implements DataTransformerInterface
{
    /**
     * @param string|null $defaultRegion Default region code (e.g. "CH")
     * @param mixed       $format        Storage format, a libphonenumber\PhoneNumberFormat value
     */
    public function __construct(
        private readonly ?string $defaultRegion,
        private readonly mixed $format,
    ) {
    }

    /**
     * Transforms a value from the original representation to a transformed representation.
     *
     * This method is called on two occasions inside a form field:
     *
     * 1. When the form field is initialized with the data attached from the datasource (object or array).
     * 2. When data from a request is submitted using {@link Form::submit()} to transform the new input data
     *    back into the renderable format. For example if you have a date field and submit '2009-10-10'
     *    you might accept this value because its easily parsed, but the transformer still writes back
     *    "2009/10/10" onto the form field (for further displaying or other purposes).
     *
     * This method must be able to deal with empty values. Usually this will
     * be NULL, but depending on your implementation other empty values are
     * possible as well (such as empty strings). The reasoning behind this is
     * that value transformers must be chainable. If the transform() method
     * of the first value transformer outputs NULL, the second value transformer
     * must be able to process that value.
     *
     * By convention, transform() should return an empty string if NULL is
     * passed.
     *
     * @param mixed $value The value in the original representation
     *
     * @return mixed The value in the transformed representation
     *
     * @throws TransformationFailedException When the transformation fails
     */
    public function transform(mixed $value): mixed
    {
        if (null === $value || '' === $value) {
            return '';
        }

        $phoneUtil = PhoneNumberUtil::getInstance();

        try {
            $phoneNumber = $phoneUtil->parse((string) $value, $this->defaultRegion);
        } catch (NumberParseException $e) {
            //treat like is empty
            return '';
        }

        return $phoneUtil->format($phoneNumber, PhoneNumberFormat::INTERNATIONAL);
    }

    /**
     * Transforms a value from the transformed representation to its original
     * representation.
     *
     * This method is called when {@link Form::submit()} is called to transform the requests tainted data
     * into an acceptable format for your data processing/model layer.
     *
     * This method must be able to deal with empty values. Usually this will
     * be an empty string, but depending on your implementation other empty
     * values are possible as well (such as NULL). The reasoning behind
     * this is that value transformers must be chainable. If the
     * reverseTransform() method of the first value transformer outputs an
     * empty string, the second value transformer must be able to process that
     * value.
     *
     * By convention, reverseTransform() should return NULL if an empty string
     * is passed.
     *
     * @param mixed $value The value in the transformed representation
     *
     * @return mixed The value in the original representation
     *
     * @throws TransformationFailedException When the transformation fails
     */
    public function reverseTransform(mixed $value): mixed
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if (!\is_scalar($value)) {
            throw new TransformationFailedException('Expected a string.');
        }

        $phoneUtil = PhoneNumberUtil::getInstance();

        try {
            return $phoneUtil->format($phoneUtil->parse((string) $value, $this->defaultRegion), $this->format);
        } catch (NumberParseException $e) {
            throw new TransformationFailedException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
