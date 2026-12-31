<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The payroll of one month as booked from an external payroll administration (loonjournaalpost):
 * what the wages cost on the debit side and what is owed for them on the credit side. Both sides
 * add up to the same total. Every amount is positive as booked on its own side, and an amount
 * that was not given is `0.00`.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PayrollJournalEntry extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the payroll journal entry.
         */
        public string $id,
        /**
         * First day of the month the payroll journal entry books.
         */
        public string $period_date,
        /**
         * `bruto_loon`, booked on the debit side. Positive; negative when it was sent so, which lowers the total of
         * that side.
         */
        public Amount $bruto_loon,
        /**
         * `werkgeversdeel_sociale_lasten`, booked on the debit side. Positive; negative when it was sent so, which
         * lowers the total of that side.
         */
        public Amount $werkgeversdeel_sociale_lasten,
        /**
         * `werkgeversdeel_pensioenkosten`, booked on the debit side. Positive; negative when it was sent so, which
         * lowers the total of that side.
         */
        public Amount $werkgeversdeel_pensioenkosten,
        /**
         * `reservering_vakantiegeld`, booked on the debit side. Positive; negative when it was sent so, which lowers
         * the total of that side.
         */
        public Amount $reservering_vakantiegeld,
        /**
         * `reservering_eindejaarsuitkering`, booked on the debit side. Positive; negative when it was sent so, which
         * lowers the total of that side.
         */
        public Amount $reservering_eindejaarsuitkering,
        /**
         * `onbelaste_reiskostenvergoedingen`, booked on the debit side. Positive; negative when it was sent so, which
         * lowers the total of that side. Leave out what the employee claimed as an expense or a trip in jortt. Jortt
         * books such a claim from the claim itself, as a cost on its own ledger account and as a payable on Nettoloon,
         * so repeating it here books the same cost twice.
         */
        public Amount $onbelaste_reiskostenvergoedingen,
        /**
         * `onbelaste_vergoedingen_gericht_vrijgesteld`, booked on the debit side. Positive; negative when it was sent
         * so, which lowers the total of that side.
         */
        public Amount $onbelaste_vergoedingen_gericht_vrijgesteld,
        /**
         * `onbelaste_vergoedingen_wkr`, booked on the debit side. Positive; negative when it was sent so, which lowers
         * the total of that side.
         */
        public Amount $onbelaste_vergoedingen_wkr,
        /**
         * `declaraties_algemeen`, booked on the debit side. Positive; negative when it was sent so, which lowers the
         * total of that side. Leave out what the employee claimed as an expense or a trip in jortt. Jortt books such a
         * claim from the claim itself, as a cost on its own ledger account and as a payable on Nettoloon, so repeating
         * it here books the same cost twice.
         */
        public Amount $declaraties_algemeen,
        /**
         * `declaraties_kantoorkosten`, booked on the debit side. Positive; negative when it was sent so, which lowers
         * the total of that side. Leave out what the employee claimed as an expense or a trip in jortt. Jortt books
         * such a claim from the claim itself, as a cost on its own ledger account and as a payable on Nettoloon, so
         * repeating it here books the same cost twice.
         */
        public Amount $declaraties_kantoorkosten,
        /**
         * `declaraties_lunch_en_diner_representatiekosten`, booked on the debit side. Positive; negative when it was
         * sent so, which lowers the total of that side. Leave out what the employee claimed as an expense or a trip in
         * jortt. Jortt books such a claim from the claim itself, as a cost on its own ledger account and as a payable
         * on Nettoloon, so repeating it here books the same cost twice.
         */
        public Amount $declaraties_lunch_en_diner_representatiekosten,
        /**
         * `declaraties_reiskosten`, booked on the debit side. Positive; negative when it was sent so, which lowers the
         * total of that side. Leave out what the employee claimed as an expense or a trip in jortt. Jortt books such a
         * claim from the claim itself, as a cost on its own ledger account and as a payable on Nettoloon, so repeating
         * it here books the same cost twice.
         */
        public Amount $declaraties_reiskosten,
        /**
         * `declaraties_auto_en_transportkosten`, booked on the debit side. Positive; negative when it was sent so,
         * which lowers the total of that side. Leave out what the employee claimed as an expense or a trip in jortt.
         * Jortt books such a claim from the claim itself, as a cost on its own ledger account and as a payable on
         * Nettoloon, so repeating it here books the same cost twice.
         */
        public Amount $declaraties_auto_en_transportkosten,
        /**
         * `declaraties_verkoopkosten`, booked on the debit side. Positive; negative when it was sent so, which lowers
         * the total of that side. Leave out what the employee claimed as an expense or a trip in jortt. Jortt books
         * such a claim from the claim itself, as a cost on its own ledger account and as a payable on Nettoloon, so
         * repeating it here books the same cost twice.
         */
        public Amount $declaraties_verkoopkosten,
        /**
         * `eindheffing_wkr`, booked on the debit side. Positive; negative when it was sent so, which lowers the total
         * of that side.
         */
        public Amount $eindheffing_wkr,
        /**
         * `pseudo_eindheffing_fossiele_autos`, booked on the debit side. Positive; negative when it was sent so, which
         * lowers the total of that side. The pseudo-eindheffing for fossil company cars that the loonaangifte declares.
         * Negative when it corrects an amount declared too high in an earlier month.
         */
        public Amount $pseudo_eindheffing_fossiele_autos,
        /**
         * `netto_inhoudingen`, booked on the credit side. Positive; negative when it was sent so, which lowers the
         * total of that side.
         */
        public Amount $netto_inhoudingen,
        /**
         * `afdrachtvermindering_speur_en_ontwikkelingswerk`, booked on the credit side. Positive; negative when it was
         * sent so, which lowers the total of that side.
         */
        public Amount $afdrachtvermindering_speur_en_ontwikkelingswerk,
        /**
         * `te_betalen_nettolonen`, booked on the credit side. Positive; negative when it was sent so, which lowers the
         * total of that side. Net wages only. A reimbursement for an expense or a trip the employee claimed in jortt is
         * already credited to Nettoloon by that claim, so including it here leaves Nettoloon open for the reimbursed
         * amount once the wages are paid.
         */
        public Amount $te_betalen_nettolonen,
        /**
         * `te_betalen_sociale_lasten_loonbelasting`, booked on the credit side. Positive; negative when it was sent so,
         * which lowers the total of that side.
         */
        public Amount $te_betalen_sociale_lasten_loonbelasting,
        /**
         * `te_betalen_pensioenpremies`, booked on the credit side. Positive; negative when it was sent so, which lowers
         * the total of that side.
         */
        public Amount $te_betalen_pensioenpremies,
        /**
         * `te_betalen_vakantiegeld`, booked on the credit side. Positive; negative when it was sent so, which lowers
         * the total of that side.
         */
        public Amount $te_betalen_vakantiegeld,
        /**
         * `te_betalen_eindejaarsuitkering`, booked on the credit side. Positive; negative when it was sent so, which
         * lowers the total of that side.
         */
        public Amount $te_betalen_eindejaarsuitkering,
        /**
         * `te_betalen_loonbeslag`, booked on the credit side. Positive; negative when it was sent so, which lowers the
         * total of that side.
         */
        public Amount $te_betalen_loonbeslag,
        /**
         * Where to act on the payroll journal entry.
         */
        public PayrollJournalEntryLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            period_date: $data['period_date'] ?? null,
            bruto_loon: Amount::fromArray($data['bruto_loon'] ?? null),
            werkgeversdeel_sociale_lasten: Amount::fromArray($data['werkgeversdeel_sociale_lasten'] ?? null),
            werkgeversdeel_pensioenkosten: Amount::fromArray($data['werkgeversdeel_pensioenkosten'] ?? null),
            reservering_vakantiegeld: Amount::fromArray($data['reservering_vakantiegeld'] ?? null),
            reservering_eindejaarsuitkering: Amount::fromArray($data['reservering_eindejaarsuitkering'] ?? null),
            onbelaste_reiskostenvergoedingen: Amount::fromArray($data['onbelaste_reiskostenvergoedingen'] ?? null),
            onbelaste_vergoedingen_gericht_vrijgesteld: Amount::fromArray($data['onbelaste_vergoedingen_gericht_vrijgesteld'] ?? null),
            onbelaste_vergoedingen_wkr: Amount::fromArray($data['onbelaste_vergoedingen_wkr'] ?? null),
            declaraties_algemeen: Amount::fromArray($data['declaraties_algemeen'] ?? null),
            declaraties_kantoorkosten: Amount::fromArray($data['declaraties_kantoorkosten'] ?? null),
            declaraties_lunch_en_diner_representatiekosten: Amount::fromArray($data['declaraties_lunch_en_diner_representatiekosten'] ?? null),
            declaraties_reiskosten: Amount::fromArray($data['declaraties_reiskosten'] ?? null),
            declaraties_auto_en_transportkosten: Amount::fromArray($data['declaraties_auto_en_transportkosten'] ?? null),
            declaraties_verkoopkosten: Amount::fromArray($data['declaraties_verkoopkosten'] ?? null),
            eindheffing_wkr: Amount::fromArray($data['eindheffing_wkr'] ?? null),
            pseudo_eindheffing_fossiele_autos: Amount::fromArray($data['pseudo_eindheffing_fossiele_autos'] ?? null),
            netto_inhoudingen: Amount::fromArray($data['netto_inhoudingen'] ?? null),
            afdrachtvermindering_speur_en_ontwikkelingswerk: Amount::fromArray($data['afdrachtvermindering_speur_en_ontwikkelingswerk'] ?? null),
            te_betalen_nettolonen: Amount::fromArray($data['te_betalen_nettolonen'] ?? null),
            te_betalen_sociale_lasten_loonbelasting: Amount::fromArray($data['te_betalen_sociale_lasten_loonbelasting'] ?? null),
            te_betalen_pensioenpremies: Amount::fromArray($data['te_betalen_pensioenpremies'] ?? null),
            te_betalen_vakantiegeld: Amount::fromArray($data['te_betalen_vakantiegeld'] ?? null),
            te_betalen_eindejaarsuitkering: Amount::fromArray($data['te_betalen_eindejaarsuitkering'] ?? null),
            te_betalen_loonbeslag: Amount::fromArray($data['te_betalen_loonbeslag'] ?? null),
            _links: PayrollJournalEntryLinks::fromArray($data['_links'] ?? null),
        );
    }
}
