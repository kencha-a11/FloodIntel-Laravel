    <style>
        * {
            box-sizing: border-box
        }

        html {
            background: #d9d9d9
        }

        body {
            margin: 0;
            padding: 16px 0;
            font-family: Calibri, Carlito, 'Segoe UI', Arial, sans-serif;
            font-size: 11pt;
            color: #000
        }

        .sheet {
            width: 612.1pt;
            min-height: 936.1pt;
            margin: 0 auto 16px;
            background: #fff;
            padding: 36pt;
            box-shadow: 0 1px 6px rgba(0, 0, 0, .35);
            font-family: 'Century Gothic', 'CenturyGothic', 'Questrial', 'URW Gothic', 'Avant Garde', sans-serif;
            overflow-wrap: break-word
        }

        .sheet.wide {
            padding: 72pt
        }

        .sheet p {
            margin: 0;
            overflow-wrap: break-word
        }

        .hdr {
            position: relative;
            font-family: 'Times New Roman', Times, 'Liberation Serif', serif;
            text-align: center
        }

        .hdr p {
            line-height: 1.15;
            margin: 0;
            text-align: center
        }

        .hdr .rule {
            border-bottom: 1.5pt solid #000;
            padding-bottom: 1pt
        }

        .logos {
            position: absolute;
            left: 174.6pt;
            top: -12.25pt;
            width: 189.5pt;
            height: 49.6pt
        }

        .tb {
            display: inline-block;
            white-space: nowrap;
            text-indent: 0;
            vertical-align: top
        }

        .lb {
            box-sizing: content-box;
            display: inline-block;
            text-indent: 0;
            white-space: nowrap;
            vertical-align: top
        }

        table {
            border-collapse: collapse;
            table-layout: fixed;
            border-spacing: 0
        }

        td {
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-word;
            min-width: 0
        }

        td p {
            margin-left: 0
        }

        tr {

            break-inside: avoid
        }

        thead {
            display: table-header-group
        }

        @page {
            size: 8.5in 13in;
            margin: 36pt
        }

        @media print {

            html,
            body {
                background: #fff;
                padding: 0
            }

            .no-print {
                display: none !important
            }

            .sheet {
                width: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
                min-height: 0;
                page-break-after: always;
                break-after: page
            }

            .sheet.wide {
                padding: 36pt
            }

            .sheet:last-child {
                page-break-after: auto;
                break-after: auto
            }
        }

        @media (max-width:660px) {
            html {
                background: #fff
            }

            .sheet {
                box-shadow: none
            }
        }
</style>
@if(!$preview)
<style>
.sheet { height: auto !important; min-height: 0 !important; overflow: visible !important; page-break-after: auto !important; }
.logos { position: static !important; display: block; margin: 0 auto 8pt auto; }
</style>
@endif
