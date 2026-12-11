<?php

namespace App\Models;

/**
 * Field-report specific name for a submitted report field value.
 *
 * The values are stored in the shared report_field_values table; this model
 * keeps the field-report naming used by the reporting views while reusing the
 * canonical value model.
 */
class FieldReportValue extends ReportFieldValue
{
    protected $table = 'report_field_values';
}
