<?php

if ( !defined( 'MEDIAWIKI' ) ) {
    die( "This is not a valid entry point.\n" );
}

class RedirectsToTargetsInSearchSuggest {

    /**
     * Hook: PrefixSearchBackend
     * Replaces redirect titles with their target titles in suggestions.
     */
    public static function onPrefixSearchBackend( $namespaces, $term, $limit, &$results ) {
        if ( empty( $results ) ) {
            return true;
        }

        $pageIds = $results; // $results is array of page_ids from default backend
        $titles = Title::newFromIDs( $pageIds );

        $newResults = [];
        $seenTargets = []; // avoid duplicate targets if multiple redirects point to same page

        foreach ( $titles as $title ) {
            if ( $title->isRedirect() ) {
                $target = $title->getRedirectTarget();
                if ( $target ) {
                    $targetText = $target->getPrefixedText();
                    if ( !in_array( $targetText, $seenTargets ) ) {
                        $newResults[] = $targetText;
                        $seenTargets[] = $targetText;
                    }
                }
                // skip adding the redirect itself
            } else {
                $text = $title->getPrefixedText();
                if ( !in_array( $text, $seenTargets ) ) {
                    $newResults[] = $text;
                    $seenTargets[] = $text;
                }
            }
        }

        $results = array_slice( $newResults, 0, $limit ); // respect original limit
        return true;
    }

}

$wgHooks['PrefixSearchBackend'][] = 'RedirectsToTargetsInSearchSuggest::onPrefixSearchBackend';