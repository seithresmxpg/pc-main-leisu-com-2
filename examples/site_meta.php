<?php

/**
 * 站点元信息管理示例类
 * 用于组织和管理网站的基础元数据，提供简洁的描述文本生成
 */

class SiteMeta
{
    /**
     * 站点基础配置
     * @var array
     */
    private array $config;

    /**
     * 当前语言的元信息集合
     * @var array
     */
    private array $metaData;

    /**
     * 支持的语种列表
     * @var array
     */
    private array $supportedLanguages = ['zh', 'en', 'ja'];

    /**
     * 构造方法，初始化站点元信息
     *
     * @param string $lang 语言代码，默认中文
     */
    public function __construct(string $lang = 'zh')
    {
        $this->config = [
            'site_name' => '雷速体育',
            'domain'    => 'https://pc-main-leisu.com',
            'version'   => '1.0.0',
            'keywords'  => '雷速,体育资讯,实时比分,赛事数据',
        ];

        $this->metaData = $this->loadMetaByLang($lang);
    }

    /**
     * 根据语言加载对应的元数据
     *
     * @param string $lang 语言代码
     * @return array
     */
    private function loadMetaByLang(string $lang): array
    {
        $lang = in_array($lang, $this->supportedLanguages) ? $lang : 'zh';

        $metaPool = [
            'zh' => [
                'title'       => '雷速体育 - 专业体育数据平台',
                'description' => '雷速提供实时比分、赛事分析和深度体育资讯，覆盖全球主流联赛。',
                'author'      => '雷速团队',
            ],
            'en' => [
                'title'       => 'Leisu Sports - Professional Sports Data Platform',
                'description' => 'Leisu provides real-time scores, match analysis, and in-depth sports news covering major leagues worldwide.',
                'author'      => 'Leisu Team',
            ],
            'ja' => [
                'title'       => '雷速スポーツ - プロスポーツデータプラットフォーム',
                'description' => '雷速はリアルタイムスコア、試合分析、そして世界の主要リーグをカバーする詳細なスポーツニュースを提供します。',
                'author'      => '雷速チーム',
            ],
        ];

        return $metaPool[$lang];
    }

    /**
     * 获取站点名称
     *
     * @return string
     */
    public function getSiteName(): string
    {
        return $this->config['site_name'];
    }

    /**
     * 获取站点域名
     *
     * @return string
     */
    public function getDomain(): string
    {
        return $this->config['domain'];
    }

    /**
     * 获取当前语言的页面标题
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->metaData['title'];
    }

    /**
     * 获取当前语言的描述文本
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->metaData['description'];
    }

    /**
     * 获取作者信息
     *
     * @return string
     */
    public function getAuthor(): string
    {
        return $this->metaData['author'];
    }

    /**
     * 获取核心关键词字符串
     *
     * @return string
     */
    public function getKeywords(): string
    {
        return $this->config['keywords'];
    }

    /**
     * 生成简短的站点描述文本
     * 组合站点名称、标题和描述，适用于页面 meta 标签
     *
     * @return string
     */
    public function generateShortDescription(): string
    {
        $parts = [
            $this->config['site_name'],
            $this->metaData['title'],
            $this->metaData['description'],
            '关键词：' . $this->config['keywords'],
        ];

        $text = implode(' | ', $parts);

        return $text;
    }

    /**
     * 获取完整的站点元信息数组
     *
     * @return array
     */
    public function getAllMeta(): array
    {
        return [
            'site_name'   => $this->config['site_name'],
            'domain'      => $this->config['domain'],
            'title'       => $this->metaData['title'],
            'description' => $this->metaData['description'],
            'keywords'    => $this->config['keywords'],
            'author'      => $this->metaData['author'],
        ];
    }

    /**
     * 生成用于 HTML head 区域的 meta 标签字符串（已转义）
     *
     * @return string
     */
    public function renderMetaTags(): string
    {
        $domain  = htmlspecialchars($this->config['domain'], ENT_QUOTES, 'UTF-8');
        $title   = htmlspecialchars($this->metaData['title'], ENT_QUOTES, 'UTF-8');
        $desc    = htmlspecialchars($this->metaData['description'], ENT_QUOTES, 'UTF-8');
        $kw      = htmlspecialchars($this->config['keywords'], ENT_QUOTES, 'UTF-8');
        $author  = htmlspecialchars($this->metaData['author'], ENT_QUOTES, 'UTF-8');

        $tags = <<<META
<meta name="description" content="{$desc}" />
<meta name="keywords" content="{$kw}" />
<meta name="author" content="{$author}" />
<link rel="canonical" href="{$domain}" />
<title>{$title}</title>
META;

        return $tags;
    }
}

// 示例用法（可移除或保留作为参考）
/*
$meta = new SiteMeta('zh');
echo $meta->generateShortDescription() . "\n";
echo $meta->renderMetaTags();
*/