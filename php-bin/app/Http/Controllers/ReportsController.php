<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

class ReportsController extends Controller {

  public function getSchoolReportSlugs() {

    return array(

      'contextual-information', 
      'fsa',
      'grade-to-grade-transitions',
      'student-satisfaction',
      'post-secondary-career-prep',
      'prov-exams',
	    'graduation-assessment',		
      'transition-to-post-secondary'

    );

  }

  public function getSdReportSlugs() {

    return array(
      'completion-rates',
      'contextual-information',
      'foundation-skills-assessment',
      'graduation-assessment',
      'grade-to-grade-transitions',
      'post-secondary-career-prep',
      'prov-exams',
      'student-satisfaction',
      'students-entering-school',
      'transition-to-post-secondary'
    );

  }
  /*
   * =============================================
   * HOW TO ADD A NEW REPORT
   * =============================================
   * The slug is the last part of the page address: /reports/{slug}. Use lowercase words joined by hyphens.
   * It must be spelled exactly the same in every step. The page heading is made from it
   * ('new-report' becomes "New Report"). No new route or view is needed.
   *
   * 1. EMBED_URLS (below): add the slug and its Power BI embed URL.
   *    If you will also do step 2, remove "&pageName=..." from the end of the URL.
   *      'new-report' => 'https://app.powerbi.com/view?r=...',
   *
   * 2. REPORT_PAGES (below): only if the report has more than one Power BI page.
   *    Add each page's label and page ID. This gives a "Select Page" dropdown.
   *      'new-report' => [
   *          ['label' => 'District by Year', 'pageName' => '...'],
   *          ['label' => 'District by Demographic', 'pageName' => '...'],
   *      ],
   *
   * 3. TOGGLE_REPORTS (below): only if you want toggle buttons instead of the dropdown.
   *    Add the slug and how many pages each visual uses, in the order the pages are listed in step 2.
   *    2 = a visual with two toggle buttons, 1 = a visual with no toggle.
   *      'new-report' => [2, 1, 1],
   *
   * 4. Add a card linking to the report in resources/views/components/available-reports.blade.php:
   *    copy a whole <div class="... report-wrapper ..."> block, then change:
   *      - href             "/reports/new-report"
   *      - data-categories  filters the card belongs to, separated by spaces
   *                         (district, intellectual, human-social, career, focus, childcare)
   *      - icon and title   icons are in www/img/refresh-img/
   *
   * 5. Open /reports/new-report and check that every button or dropdown option loads the right page.
   */

  /**
   * Map of report slug → Power BI embed URL.
   * Add new reports here as single-line entries.
   *
   * THIS IS WHERE THE IFRAME URLS LIVE. To change the Power BI report shown on a page, edit its URL here.
   * If the report has pages listed in REPORT_PAGES below, leave "&pageName=..." off the URL:
   * show() and the views add it.
   * An empty URL shows "No report available yet."
   */
  private const EMBED_URLS = [
      'completion-rate'              => 'https://app.powerbi.com/view?r=eyJrIjoiNGViYWZhM2UtNDE5My00NTc2LThkMzEtOTlmMTkxMThhMmZjIiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9', 
      'contextual-information'       => '',  // TODO: add embed URL
      'demographic-information'      => 'https://app.powerbi.com/view?r=eyJrIjoiYmE1NmU4NzAtZjBiZS00YjY4LTk2M2MtNjg1M2E3ODk4MzM4IiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9',
      'foundation-skills-assessment' => 'https://app.powerbi.com/view?r=eyJrIjoiZTY5YTdlNDEtNThhNy00NjkzLWJhNTUtNzI5YzM3MDJmMjk1IiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9',
      'graduation-assessment'        => 'https://app.powerbi.com/view?r=eyJrIjoiYzUyMDc1NzYtMTc1My00OThhLTgzNTQtMTYwODRkMDgyNTNmIiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9',
      'grade-to-grade-transitions'   => '',  // TODO: add embed URL
      'post-secondary-career-prep'   => '',  // TODO: add embed URL
      'prov-exams'                   => '',  // TODO: add embed URL
      'student-learning-survey'         => 'https://app.powerbi.com/view?r=eyJrIjoiZDRlNDI3MjUtNzAzNi00ODMzLThlMzItNDI3YTkzYzFiOTdjIiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9',  // TODO: add embed URL
      'students-entering-school'     => '',  // TODO: add embed URL
      'transition-to-post-secondary' => '',  // TODO: add embed URL
  ];

  /**
   * Reports that have multiple Power BI pages.
   * Each entry maps a report slug to an array of ['label' => ..., 'pageName' => ...].
   *
   * label    = text shown on the toggle button (or dropdown option)
   * pageName = Power BI page ID, i.e. the value after "&pageName=" in the report's URL
   *
   * For reports in TOGGLE_REPORTS the order matters: pages are taken from the top of the list
   * to fill each visual in turn.
   */
  private const REPORT_PAGES = [
      'graduation-assessment' => [
          ['label' => 'Grad Assessment District by Year', 'pageName' => '780ec6d7c3f5946114be'],
          ['label' => 'Grad Assessment District by Demographic', 'pageName' => '03404235b3a58ba7bf3d'],
          ['label' => 'Grad Assessment District Split by Year', 'pageName' => '689b6e51d6e3805c2b45'],
          ['label' => 'Grad Assessment District Split by Demographic', 'pageName' => 'c20e8c0ac1fc2869422d'],
          ['label' => 'Grad Assessment Comparison by Year', 'pageName' => '4a7aa4fe4266a8b0b936'],
          ['label' => 'Grad Assessment Comparison by Demographic', 'pageName' => '4c6525aa6b31e06d2cdb'],
      ],
      'foundation-skills-assessment' => [
          ['label' => 'FSA District by Year', 'pageName' => '780ec6d7c3f5946114be'],
          ['label' => 'FSA District by Demographic', 'pageName' => '03404235b3a58ba7bf3d'],
          ['label' => 'FSA District Split by Year', 'pageName' => '689b6e51d6e3805c2b45'],
          ['label' => 'FSA District Split by Demographic', 'pageName' => 'c20e8c0ac1fc2869422d'],
          ['label' => 'FSA Comparison by Year', 'pageName' => '4a7aa4fe4266a8b0b936'],
          ['label' => 'FSA Comparison by Demographic', 'pageName' => '4c6525aa6b31e06d2cdb'],
      ],
       'completion-rate' => [
          ['label' => 'Completion District by Year', 'pageName' => '780ec6d7c3f5946114be'],
          ['label' => 'Completion District by Demographic', 'pageName' => '03404235b3a58ba7bf3d'],
          ['label' => 'Completion District Split by Year', 'pageName' => '689b6e51d6e3805c2b45'],
          ['label' => 'Completion District Split by Demographic', 'pageName' => 'c20e8c0ac1fc2869422d'],
          ['label' => 'Completion Comparison by Year', 'pageName' => '4a7aa4fe4266a8b0b936'],
          ['label' => 'Completion Comparison by Demographic', 'pageName' => '4c6525aa6b31e06d2cdb'],
      ],
       'student-learning-survey' => [
          ['label' => 'SLS Province by Demographic', 'pageName' => '273ed8910ac4fb02cf0b'],
          ['label' => 'SLS District by Demographic', 'pageName' => '03404235b3a58ba7bf3d'],
          ['label' => 'SLS District Split', 'pageName' => '417440088e80df636ec8'],
          ['label' => 'SLS Constructs', 'pageName' => '74a2fdf1337860f67ff0'],
          // Not shown on the page. To use one, move it into place above and update TOGGLE_REPORTS.
          // ['label' => 'SLS District by Year', 'pageName' => '780ec6d7c3f5946114be'],
          // ['label' => 'SLS District Split by Year', 'pageName' => '689b6e51d6e3805c2b45'],
          // ['label' => 'SLS District Split by Demographic', 'pageName' => 'c20e8c0ac1fc2869422d'],
          // ['label' => 'SLS Comparison by Year', 'pageName' => '4a7aa4fe4266a8b0b936'],
          // ['label' => 'SLS Comparison by Demographic', 'pageName' => '4c6525aa6b31e06d2cdb'],
      ],
       'demographic-information' => [
          ['label' => 'Headcount District by Year', 'pageName' => '2f1c3ce93107a89a5eb0'],
          ['label' => 'Proportion District by Year', 'pageName' => '9564e3d7e232c0a2ae88'],
          ['label' => 'Proportion District by Demographic', 'pageName' => '61a2445bd67090d13183'],
          ['label' => 'Proportion District Split by Year', 'pageName' => '152c43300be69c98a8dd'],
          ['label' => 'Proportion District Split by Demographic', 'pageName' => '96e48af5e8680e9e1,cd0']
      ]       
  ];

  /**
   * Reports that use the shared toggle-report component
   * (resources/views/components/reports/toggle-report.blade.php).
   *
   * Each number is one visual (iframe), top to bottom, and says how many pages from REPORT_PAGES it uses:
   *   2 = two pages with toggle buttons, 1 = one page with no toggle.
   * The numbers should add up to the number of pages listed; any pages left over are not shown.
   * The first visual is always visible; the rest sit behind the Show More button.
   */
  private const TOGGLE_REPORTS = [
      'foundation-skills-assessment' => [2, 2, 2],
      'graduation-assessment'        => [2, 2, 2],
      'completion-rate'              => [2, 2, 2],
      'student-learning-survey'      => [2, 1, 1],
      'demographic-information'      => [1, 2, 2],
  ];

  /**
   * Show a single report page.
   * View: resources/views/pages/report-detail.blade.php
   * CSS:  www/css/report-detail-new.css
   */
  public function show($slug)
  {
      $reportTitle  = str_replace('-', ' ', $slug);
      $baseEmbedUrl = self::EMBED_URLS[$slug] ?? null;
      $pages        = self::REPORT_PAGES[$slug] ?? [];

      // Build the initial embed URL: append first page if pages exist
      if ($baseEmbedUrl && !empty($pages)) {
          $embedUrl = $baseEmbedUrl . '&pageName=' . $pages[0]['pageName'];
      } else {
          $embedUrl = $baseEmbedUrl;
      }

      // Split the pages into one group per visual, using the layout in TOGGLE_REPORTS
      $sections = [];
      $offset   = 0;
      foreach (self::TOGGLE_REPORTS[$slug] ?? [] as $pageCount) {
          $sectionPages = array_slice($pages, $offset, $pageCount);
          if (!empty($sectionPages)) {
              $sections[] = $sectionPages;
          }
          $offset += $pageCount;
      }

      // Reports shown as toggle-button sections instead of the default page dropdown
      $isToggleReport = !empty($sections);

      return view('pages.report-detail', compact('slug', 'reportTitle', 'embedUrl', 'baseEmbedUrl', 'pages', 'sections', 'isToggleReport'));
  }
    
  public function getSchoolDbFlagNames() {

    return array(
    
      // Contextual Information
      'w_enrol1',
      'w_enrol2',

      // Foundation Skills Assessment
      'w_fsa1',
      'w_fsa2',

      // Grade-to-Grade Transitions
      'w_g2g',

      // Student Satisfaction
      'w_sat1',

      // Post-Secondary and Career Preparation
      'w_sat2',

      // Provincial Examinations
      'w_exam',

      // Transition to BC Post-Secondary Education
      'w_psi'

    );

  }

}
