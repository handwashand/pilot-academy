<?php

/*
 * Translating lesson videos with Descript. Keys mirror in every language (see
 * StudentSiteTranslationTest). See docs/descript-integration.md.
 */

return [
    'action' => [
        'button' => 'Traduzir vídeo',
        'heading' => 'Traduzir o vídeo com o Descript',
        'description' => 'O Descript traduz o que é dito no vídeo e cria a voz dublada e as legendas de cada idioma marcado. Cada idioma é traduzido uma única vez e guardado aqui, então pedir de novo nunca gasta créditos duas vezes. Só é possível enviar vídeos enviados por upload, não links do YouTube.',
        'video' => 'Vídeo',
        'languages' => 'Idiomas',
        'languages_help' => 'Os idiomas já traduzidos ou em andamento aparecem, mas não podem ser enviados de novo.',
        'kind' => 'O que gerar',
        'kind_dub' => 'Voz — o vídeo dublado nesse idioma',
        'kind_transcript' => 'Somente legendas e transcrição',
        'kind_help' => 'Uma voz dublada consome mais créditos de IA do que legendas. Cada resultado é gerado uma única vez e guardado aqui.',
        'confirmation' => 'Compreendo que isto envia o vídeo carregado selecionado para o Descript e pode consumir minutos de multimédia e créditos de IA.',
        'confirmation_required' => 'Confirme que pretende enviar este vídeo para o Descript e utilizar créditos.',
        'submit' => 'Iniciar tradução',
        'requested' => 'Tradução iniciada',
        'requested_body' => 'O Descript está trabalhando em: :languages. Continua em segundo plano enquanto o painel estiver em uso, então você pode sair desta página. Uma dublagem leva alguns minutos.',
        'nothing_new' => 'Nada novo para traduzir',
        'nothing_new_body' => 'Todos os idiomas escolhidos já estão traduzidos ou em andamento.',
        'check' => 'Verificar andamento',
        'checked' => 'Andamento verificado',
        'checked_body' => ':done concluídos, :running em andamento, :failed com erro.',
        'option' => ':language — :status',
    ],

    'status' => [
        'pending' => 'aguardando',
        'translating' => 'traduzindo',
        'dubbing' => 'adicionando a voz',
        'exporting' => 'salvando',
        'done' => 'concluído',
        'failed' => 'erro — marque para tentar de novo',
    ],

    'errors' => [
        'unreachable' => 'Não foi possível contatar o Descript. Tente de novo em alguns minutos.',
        'out_of_credits' => 'O plano do Descript ficou sem créditos de IA ou minutos de mídia.',
        'auth' => 'O Descript recusou o token da API. Verifique DESCRIPT_API_TOKEN no servidor.',
        'busy' => 'O Descript está ocupado. Haverá uma nova tentativa na próxima verificação.',
        'unavailable' => 'O Descript está com problemas agora. Haverá uma nova tentativa na próxima verificação.',
        'rejected' => 'O Descript recusou o pedido.',
        'translation_failed' => 'O Descript não conseguiu traduzir este vídeo.',
        'composition_not_found' => 'O Descript terminou, mas a versão traduzida não pôde ser identificada.',
        'no_subtitles' => 'O Descript terminou, mas as legendas traduzidas vieram vazias.',
        'dub_failed' => 'O Descript não conseguiu dublar este vídeo.',
        'file_missing' => 'O arquivo de vídeo enviado não está no armazenamento.',
        'import_failed' => 'O Descript não conseguiu importar este vídeo.',
    ],
    'course' => [
        'button' => 'Traduzir os vídeos das aulas',
        'heading' => 'Traduzir todos os vídeos de aulas deste curso',
        'description' => ':videos vídeos enviados de :lessons aulas serão mandados ao Descript para os idiomas marcados. Um vídeo ou idioma já traduzido ou em andamento é ignorado e não custa nada. Usa minutos de mídia e créditos de IA do Descript.',
        'submit' => 'Colocar na fila',
        'queued' => 'Traduções na fila',
        'queued_body' => ':count traduções na fila. Clique em Verificar andamento para iniciá-las — cada uma leva alguns minutos.',
    ],

    'cancel' => [
        'button' => 'Cancelar traduções',
        'heading' => 'Cancelar as traduções em andamento',
        'description' => 'Marque os idiomas que deseja parar. Uma etapa que a Descript já começou não é retirada, mas nenhuma etapa seguinte é iniciada. Um idioma cancelado aparece com erro e pode ser traduzido de novo depois com Traduzir vídeo.',
        'submit' => 'Cancelar',
        'option' => ':language — :count em andamento',
        'done' => 'Traduções canceladas',
        'done_body' => ':count tradução cancelada.|:count traduções canceladas.',
        'cancelled_by' => 'Cancelada por :name.',
    ],

    'remake' => [
        'button' => 'Refazer',
        'heading' => 'Refazer uma tradução concluída',
        'description' => 'Para uma dublagem concluída que precisa ser refeita, por exemplo depois de corrigir a redação. A versão concluída é removida, os alunos veem o vídeo original até a nova ficar pronta, e a Descript é paga de novo por cada idioma marcado.',
        'submit' => 'Refazer',
        'done' => 'Refazendo',
    ],
];
