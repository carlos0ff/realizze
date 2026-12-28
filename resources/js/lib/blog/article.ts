export interface Article {
    reading_minutes?: number
    author?: { name: string; photo?: string | null } | null
    title: string
    subtitle: string | null
    slug: string
    cover: string | null
    category: { title: string; slug: string } | null
    published_at: string
}

export const defaultAuthor = {
    name: 'José Carlos',
    photo: 'https://github.com/carlos0ff.png?size=96',
}

const publishedDate = new Intl.DateTimeFormat('pt-BR', { dateStyle: 'long' })

export function articleDate(date: string) {
    return publishedDate.format(new Date(date.replace(' ', 'T')))
}
